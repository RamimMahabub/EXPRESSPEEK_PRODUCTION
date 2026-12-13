<?php

use App\Http\Controllers\Agent\ShipmentController;
use App\Http\Controllers\Api\QuoteController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CityPageController;
use App\Http\Controllers\CountryPageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicShipmentController;
use App\Http\Controllers\SeoPageController;
use App\Http\Controllers\SourcingRequestController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public homepage — DHL-style landing (guests + all authenticated users)
Route::get('/csrf-token', fn () => response()->json(['token' => csrf_token()]))->name('csrf-token');
Route::get('/locale/{locale}', function (Request $request, string $locale) {
    $request->session()->put('locale', $locale);
    $cookie = cookie('app_locale', $locale, 60 * 24 * 365);

    $previous = url()->previous();
    $appUrl = rtrim(config('app.url') ?: $request->getSchemeAndHttpHost(), '/');
    $parsedPrev = parse_url($previous);
    $prevPath = $parsedPrev['path'] ?? '/';
    $prevQuery = isset($parsedPrev['query']) ? '?' . $parsedPrev['query'] : '';

    // If switching to English while on a /bn prefixed SEO route, redirect to the English equivalent.
    if ($locale === 'en' && ($prevPath === '/bn' || str_starts_with($prevPath, '/bn/'))) {
        $targetPath = substr($prevPath, 3) ?: '/';
        return redirect($targetPath . $prevQuery)->withCookie($cookie);
    }

    // Avoid redirect loop back to /locale/*
    if (str_starts_with($prevPath, '/locale/')) {
        return redirect()->route('home')->withCookie($cookie);
    }

    return redirect()->back(fallback: route('home'))->withCookie($cookie);
})->whereIn('locale', ['en', 'bn'])->name('locale.switch');

Route::get('/locale/bn-dict.js', function () {
    $path = base_path('lang/bn.json');
    $dict = is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
    $json = json_encode($dict, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $js = <<<JS
(function(){
  if (window.__epBnTranslatorInit) return;
  window.__epBnTranslatorInit = true;
  var raw = {$json};
  var map = Object.create(null);
  var lowerMap = Object.create(null);
  for (var k in raw) {
    if (!Object.prototype.hasOwnProperty.call(raw, k)) continue;
    var nk = k.replace(/\\s+/g, ' ').trim();
    map[nk] = raw[k];
    lowerMap[nk.toLowerCase()] = raw[k];
  }

  function lookup(text) {
    if (!text || !/[A-Za-z]/.test(text)) return null;
    var norm = text.replace(/\\s+/g, ' ').trim();
    if (!norm) return null;
    if (map[norm]) return map[norm];
    var lower = norm.toLowerCase();
    if (lowerMap[lower]) return lowerMap[lower];

    // Trailing punctuation handling (: * ... → -> .)
    var punctMatch = norm.match(/^(.*?)([:*!.?]|\\.\\.\\.|→|->)$/);
    if (punctMatch) {
      var base = punctMatch[1].trim();
      var suffix = punctMatch[2];
      var tr = map[base] || lowerMap[base.toLowerCase()];
      if (tr) return tr + (suffix === '->' ? ' →' : suffix);
    }

    // Dynamic patterns for Alpine/JS UI
    var m;
    if ((m = norm.match(/^Package\\s+(\\d+)$/i))) return 'প্যাকেজ ' + m[1];
    if ((m = norm.match(/^Pkg\\s+(\\d+):\\s*(.+)$/i))) return 'প্যাকেজ ' + m[1] + ': ' + m[2];
    if ((m = norm.match(/^Comparing\\s+(\\d+)\\s+Carriers\\.\\.\\.$/i))) return m[1] + 'টি ক্যারিয়ার তুলনা করা হচ্ছে...';
    if ((m = norm.match(/^Billable weight:\\s*([0-9.]+)\\s*KG(?:\\s*·\\s*(Document|Non-document))?$/i))) {
      var t = m[2] ? (' · ' + (m[2].toLowerCase() === 'document' ? 'ডকুমেন্ট' : 'নন-ডকুমেন্ট')) : '';
      return 'বিলযোগ্য ওজন: ' + m[1] + ' কেজি' + t;
    }
    if ((m = norm.match(/^·\\s*(Document|Non-document)$/i))) {
      return '· ' + (m[1].toLowerCase() === 'document' ? 'ডকুমেন্ট' : 'নন-ডকুমেন্ট');
    }
    if ((m = norm.match(/^·\\s*(\\d+)\\s+packages?\\s*·\\s*([0-9.]+)\\s*KG\\s+total$/i))) {
      return '· ' + m[1] + 'টি প্যাকেজ · মোট ' + m[2] + ' কেজি';
    }
    if ((m = norm.match(/^carrier options? available, sorted by total cost\\.?$/i))) {
      return 'টি ক্যারিয়ার অপশন পাওয়া গেছে (সর্বনিম্ন খরচ অনুযায়ী সাজানো)।';
    }
    if ((m = norm.match(/^Shipment\\s+((?=[A-Z0-9-]*\\d)[A-Z0-9-]+)$/i))) return 'শিপমেন্ট ' + m[1];
    if ((m = norm.match(/^Welcome back,\\s*(.+?)(\\.?)$/i))) return 'স্বাগতম, ' + m[1] + m[2];
    if ((m = norm.match(/^Step\\s+(\\d+)$/i))) return 'ধাপ ' + m[1];
    if ((m = norm.match(/^(\\d+)\\s+(piece|pieces)$/i))) return m[1] + 'টি পিস';
    if ((m = norm.match(/^Showing\\s+(\\d+)\\s+to\\s+(\\d+)\\s+of\\s+(\\d+)\\s+results?$/i))) {
      return m[3] + 'টি ফলাফলের মধ্যে ' + m[1] + ' থেকে ' + m[2] + ' দেখানো হচ্ছে';
    }
    if ((m = norm.match(/^Call\\s+(\\+?[0-9\\s-]+)$/i))) return 'কল করুন ' + m[1];
    if ((m = norm.match(/^(\\d+)\\s+Carriers$/i))) return m[1] + 'টি ক্যারিয়ার';
    if ((m = norm.match(/^(\\d+)\\+?\\s+Countries$/i))) return m[1] + '+ দেশ';

    return null;
  }

  var SKIP_TAGS = { SCRIPT:1, STYLE:1, TEXTAREA:1, CODE:1, PRE:1, SVG:1, NOSCRIPT:1 };

  function isSkipped(node) {
    var el = node.nodeType === 1 ? node : node.parentElement;
    while (el) {
      if (SKIP_TAGS[el.tagName]) return true;
      if (el.hasAttribute && el.hasAttribute('data-no-translate')) return true;
      el = el.parentElement;
    }
    return false;
  }

  function translateTextNode(node) {
    if (!node || node.nodeType !== 3) return;
    if (isSkipped(node)) return;
    var val = node.nodeValue;
    if (!val || !/[A-Za-z]/.test(val)) return;
    var match = val.match(/^(\\s*)([\\s\\S]*?)(\\s*)$/);
    if (!match) return;
    var tr = lookup(match[2]);
    if (tr && tr !== match[2]) {
      node.nodeValue = match[1] + tr + match[3];
    }
  }

  function translateAttributes(el) {
    if (!el || el.nodeType !== 1 || isSkipped(el)) return;
    var attrs = ['placeholder', 'title', 'aria-label'];
    for (var i = 0; i < attrs.length; i++) {
      var a = attrs[i];
      if (el.hasAttribute(a)) {
        var v = el.getAttribute(a);
        var tr = lookup(v);
        if (tr && tr !== v) el.setAttribute(a, tr);
      }
    }
    if (el.tagName === 'INPUT' && (el.type === 'submit' || el.type === 'button') && el.value) {
      var trVal = lookup(el.value);
      if (trVal && trVal !== el.value) el.value = trVal;
    }
  }

  function walk(root) {
    if (!root) return;
    if (root.nodeType === 3) { translateTextNode(root); return; }
    if (root.nodeType !== 1) return;
    if (isSkipped(root)) return;
    translateAttributes(root);
    var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT);
    var cur;
    while ((cur = walker.nextNode())) {
      if (cur.nodeType === 3) translateTextNode(cur);
      else if (cur.nodeType === 1) translateAttributes(cur);
    }
  }

  function start() {
    walk(document.body);
    var observer = new MutationObserver(function(mutations) {
      for (var i = 0; i < mutations.length; i++) {
        var m = mutations[i];
        if (m.type === 'characterData') {
          translateTextNode(m.target);
        } else if (m.type === 'attributes') {
          translateAttributes(m.target);
        } else if (m.addedNodes && m.addedNodes.length) {
          for (var j = 0; j < m.addedNodes.length; j++) {
            walk(m.addedNodes[j]);
          }
        }
      }
    });
    observer.observe(document.body, {
      subtree: true,
      childList: true,
      characterData: true,
      attributes: true,
      attributeFilter: ['placeholder', 'title', 'aria-label']
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();
JS;

    return response($js, 200, [
        'Content-Type' => 'application/javascript; charset=UTF-8',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->name('locale.bn-dict');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/track', [HomeController::class, 'track'])->name('track');
Route::get('/quote', [HomeController::class, 'quote'])->name('quote');
Route::view('/volumetric-weight-calculator', 'tools.volumetric-weight-calculator')
    ->name('volumetric-weight-calculator');
Route::get('/shipment/guest/create', [PublicShipmentController::class, 'create'])->name('shipment.guest.create');
Route::get('/shipment/carriers', [ShipmentController::class, 'getCarriers'])->name('shipment.carriers.available');
Route::get('/shipment/create', function (Request $request) {
    if (! auth()->check()) {
        return redirect()->route('shipment.guest.create', $request->query());
    }

    $user = auth()->user();

    return redirect()->route($user->shipmentCreateRouteName(), $request->query());
})->name('shipment.create');
Route::post('/shipment', [PublicShipmentController::class, 'store'])->name('shipment.store');
Route::get('/shipment/{shipment}/waybill', [PublicShipmentController::class, 'printWaybill'])
    ->middleware('signed')
    ->name('shipment.waybill');
Route::get('/shipment/{shipment}/invoice', [PublicShipmentController::class, 'printInvoice'])
    ->middleware('signed')
    ->name('shipment.invoice');

// Compatibility endpoints for serverless environments where API-prefixed routes can be remapped.
Route::post('/quote', [QuoteController::class, 'index']);

// Sourcing Requests — "Shop from Bangladesh" (public, no login required)
Route::get('/sourcing', [SourcingRequestController::class, 'create'])->name('sourcing.create');
Route::post('/sourcing', [SourcingRequestController::class, 'store'])->name('sourcing.store');
Route::get('/sourcing/success', [SourcingRequestController::class, 'success'])->name('sourcing.success');

// Business Applications
Route::get('/business', [BusinessController::class, 'index'])->name('business.index');
Route::post('/business', [BusinessController::class, 'store'])->name('business.store');

// SEO Pages — Terms, Privacy, Help, Customer Service
Route::get('/terms', [SeoPageController::class, 'terms'])->name('terms');
Route::get('/privacy', [SeoPageController::class, 'privacy'])->name('privacy');
Route::get('/help', [SeoPageController::class, 'help'])->name('help');
Route::get('/customer-service', [SeoPageController::class, 'customerService'])->name('customer-service');

// Country & City Landing Pages (SEO)
Route::get('/ship-to/{country}', [CountryPageController::class, 'show'])->name('ship-to');
Route::get('/ship-from/{city}', [CityPageController::class, 'show'])->name('ship-from');

// Blog / Resources
Route::get('/resources', [BlogController::class, 'index'])->name('blog.index');
Route::get('/resources/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Bangla Localized Routes
Route::prefix('bn')->middleware([SetLocale::class])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('bn.home');
    Route::get('/track', [HomeController::class, 'track'])->name('bn.track');
    Route::get('/quote', [HomeController::class, 'quote'])->name('bn.quote');
    Route::get('/sourcing', [SourcingRequestController::class, 'create'])->name('bn.sourcing.create');
    Route::get('/terms', [SeoPageController::class, 'terms'])->name('bn.terms');
    Route::get('/privacy', [SeoPageController::class, 'privacy'])->name('bn.privacy');
    Route::get('/help', [SeoPageController::class, 'help'])->name('bn.help');
    Route::get('/customer-service', [SeoPageController::class, 'customerService'])->name('bn.customer-service');
});

// /dashboard redirects admins/agents to their panels; customers and guests go to /
Route::get('/dashboard', function () {
    if (! auth()->check()) {
        return redirect()->route('home');
    }
    return redirect()->route(auth()->user()->dashboardRouteName());
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile and Notification routes (all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/all', [App\Http\Controllers\NotificationController::class, 'all'])->name('notifications.all');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// Kept as a safe bookmark for cPanel deployments without terminal access.
// The actual updater is protected by the existing administrator middleware.
Route::get('/cpanel-update', fn () => redirect()->route('admin.system-update'))
    ->middleware(['auth', 'verified', 'role:admin']);

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/customer.php';
require __DIR__.'/agent.php';
