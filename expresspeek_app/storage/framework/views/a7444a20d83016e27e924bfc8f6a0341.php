

<?php $__env->startSection('seo_title', 'Shop from Bangladesh | Sourcing & Shipping for Bangladeshi Expats Abroad'); ?>
<?php $__env->startSection('seo_description', 'Living in the UK, USA, Australia, or Europe? We source any product from Bangladesh — traditional clothing, dry foods, local goods — and ship it to your door worldwide.'); ?>

<?php $__env->startPush('head'); ?>
<style>
    .sourcing-hero {
        background: #0B1A3B;
        position: relative;
        overflow: hidden;
    }
    .sourcing-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 80% 20%, rgba(22, 82, 197, 0.25), transparent 55%);
    }
    .form-card {
        background: #ffffff;
    }
    .input-field {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
    }
    .input-field:focus {
        border-color: #1652C5;
        box-shadow: 0 0 0 3px rgba(22, 82, 197, 0.12);
    }
    .input-field::placeholder { color: #94a3b8; }
    .form-label {
        display: block;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.375rem;
    }
    .upload-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 0.75rem;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: #f8fafc;
    }
    .upload-zone:hover, .upload-zone.dragover {
        border-color: #1652C5;
        background: #eff6ff;
    }
    .submit-btn {
        width: 100%;
        padding: 0.95rem 2rem;
        background: #1652C5;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        border: none;
        border-radius: 0.875rem;
        cursor: pointer;
        transition: background-color 0.15s, opacity 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
    }
    .submit-btn:hover { background: #1243a3; }
    .submit-btn:disabled { opacity: 0.65; cursor: not-allowed; }
    .error-msg { color: #dc2626; font-size: 0.78rem; margin-top: 0.35rem; font-weight: 500; }
    @keyframes bounceIn { 0%{transform:scale(0.6);opacity:0} 70%{transform:scale(1.05)} 100%{transform:scale(1);opacity:1} }
    .input-with-icon-left {
        padding-left: 2.5rem !important;
    }
    .input-with-icon-right {
        padding-right: 2.5rem !important;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<section class="sourcing-hero py-10 md:py-14">
    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 mb-2">Shop From Bangladesh</p>
        <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight">
            Edit Sourcing Request <?php echo e($sourcingRequest->reference_number ?? ''); ?>

        </h1>
        <p class="text-slate-300 text-sm mt-2">
            Update recipient details or requested products below and save your changes.
        </p>
    </div>
</section>


<section class="max-w-3xl mx-auto px-4 sm:px-6 -mt-6 pb-20">
    <div class="form-card rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

        
        <div class="bg-[#0B1A3B] px-6 sm:px-8 py-5 border-b border-slate-800">
            <h2 class="text-base sm:text-lg font-bold text-white">Shop From Bangladesh Form</h2>
            <p class="text-slate-300 text-xs sm:text-sm mt-0.5">All fields marked * are required.</p>
        </div>

        
        <?php if(session('success')): ?>
        <div class="mx-6 sm:mx-8 mt-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl flex items-center gap-3 text-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>

        
        <?php if($errors->any()): ?>
        <div class="mx-6 sm:mx-8 mt-6 bg-blue-50 border border-blue-200 text-slate-800 px-5 py-4 rounded-xl text-sm">
            <p class="font-semibold text-[#0B1A3B] mb-1.5">Please check the following details before saving:</p>
            <ul class="list-disc list-inside space-y-1 text-slate-700">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="<?php echo e($formAction ?? route('sourcing.store')); ?>" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-7" id="sourcing-form">
            <?php echo csrf_field(); ?>
            <?php if(isset($sourcingRequest)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>
            <input type="hidden" name="return_to" value="<?php echo e(old('return_to', url()->previous())); ?>">

            
            <div>
                <h3 class="text-xs font-bold text-[#0B1A3B] uppercase tracking-widest mb-5 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-md bg-[#0B1A3B] text-white flex items-center justify-center text-[10px] font-bold">1</span>
                    Contact & Delivery Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    
                    <div>
                        <label for="customer_name" class="form-label">Full Name *</label>
                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            value="<?php echo e(old('customer_name', $sourcingRequest->customer_name)); ?>"
                            placeholder="e.g. Ahmed Rahman"
                            class="input-field <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required
                        >
                        <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="error-msg"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="md:col-span-2">
                        <div
                            x-data="{
                                open: false,
                                q: <?php echo \Illuminate\Support\Js::from(old('destination_country', $sourcingRequest->destination_country ?? ''))->toHtml() ?>,
                                hi: -1,
                                selectedCode: <?php echo \Illuminate\Support\Js::from(old('destination_country_code', $sourcingRequest->destination_country_code ?? ''))->toHtml() ?>,
                                selectedName: <?php echo \Illuminate\Support\Js::from(old('destination_country', $sourcingRequest->destination_country ?? ''))->toHtml() ?>,
                                get opts() {
                                    const all = window.SOURCING_COUNTRIES || [];
                                    if (!this.q) return all;
                                    const s = this.q.toLowerCase().trim();
                                    const byStart = [], byContains = [];
                                    for (const c of all) {
                                        const name = c.name.toLowerCase();
                                        const code = c.code.toLowerCase();
                                        let matchesAlias = false;
                                        if (s === 'us' || s === 'usa') {
                                            if (code === 'us' || name === 'united states') matchesAlias = true;
                                        } else if (s === 'uk') {
                                            if (code === 'gb' || name === 'united kingdom') matchesAlias = true;
                                        } else if (s === 'uae') {
                                            if (code === 'ae' || name === 'united arab emirates') matchesAlias = true;
                                        }
                                        if (name.startsWith(s) || matchesAlias || code === s) { byStart.push(c); continue; }
                                        if (name.includes(s) || code.startsWith(s)) byContains.push(c);
                                    }
                                    return [...byStart, ...byContains];
                                },
                                pick(c) {
                                    this.selectedCode = c.code;
                                    this.selectedName = c.name;
                                    this.q = c.name;
                                    this.open = false;
                                    this.hi = -1;
                                    $dispatch('update-phone-country', c.code);
                                },
                                clear() { this.selectedCode = ''; this.selectedName = ''; this.q = ''; this.open = true; },
                                onFocus() { this.open = true; if (this.selectedName && this.q === this.selectedName) this.q = ''; },
                                onClose() { this.open = false; if (this.selectedName) this.q = this.selectedName; },
                                onKey(e) {
                                    if (!this.open) return;
                                    if (e.key === 'ArrowDown') { e.preventDefault(); this.hi = Math.min(this.hi + 1, this.opts.length - 1); }
                                    else if (e.key === 'ArrowUp') { e.preventDefault(); this.hi = Math.max(this.hi - 1, 0); }
                                    else if (e.key === 'Enter') { e.preventDefault(); if (this.hi >= 0 && this.opts[this.hi]) this.pick(this.opts[this.hi]); }
                                    else if (e.key === 'Escape') { this.onClose(); }
                                }
                            }"
                            @click.away="onClose()"
                            class="relative"
                        >
                            <label class="form-label">Destination Country *</label>
                            <div class="relative">
                                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input
                                    type="text"
                                    x-model="q"
                                    :placeholder="selectedName || 'Search your country...'"
                                    @focus="onFocus()"
                                    @keydown="onKey($event)"
                                    autocomplete="off"
                                    class="input-field input-with-icon-left input-with-icon-right <?php $__errorArgs = ['destination_country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    id="destination_country_search"
                                    required
                                >
                                <button x-show="selectedName" type="button" @click="clear()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div x-show="open" x-transition class="absolute top-full left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-64 overflow-y-auto">
                                <template x-for="(c, i) in opts" :key="c.code">
                                    <div @click="pick(c)" :class="hi === i ? 'bg-blue-50 text-[#1652C5]' : 'text-slate-700 hover:bg-slate-50'"
                                        class="flex items-center justify-between px-4 py-2.5 text-sm cursor-pointer transition-colors min-h-[42px]">
                                        <span x-text="c.name"></span>
                                        <span x-text="c.code" class="text-xs font-mono text-slate-400 ml-2 shrink-0"></span>
                                    </div>
                                </template>
                                <div x-show="opts.length === 0" class="px-4 py-3 text-sm text-slate-400 italic">No countries found</div>
                            </div>

                            
                            <input type="hidden" name="destination_country" :value="selectedName || q">
                            <input type="hidden" name="destination_country_code" :value="selectedCode">

                            <?php $__errorArgs = ['destination_country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="error-msg mt-1.5"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-5">

                    
                    <div class="mb-4">
                        <label for="destination_address" class="form-label">Address *</label>
                        <input type="text" id="destination_address" name="destination_address" value="<?php echo e(old('destination_address', $sourcingRequest->destination_address)); ?>" placeholder="Street address" class="input-field <?php $__errorArgs = ['destination_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['destination_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg mt-1.5"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-4">
                        <input type="text" name="destination_address2" value="<?php echo e(old('destination_address2', $sourcingRequest->destination_address2)); ?>" placeholder="Address line 2 (optional)" class="input-field">
                    </div>
                    <div class="mb-5">
                        <input type="text" name="destination_address3" value="<?php echo e(old('destination_address3', $sourcingRequest->destination_address3)); ?>" placeholder="Address line 3 (optional)" class="input-field">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="destination_postal_code" class="form-label">Postal Code</label>
                            <input type="text" id="destination_postal_code" name="destination_postal_code" value="<?php echo e(old('destination_postal_code', $sourcingRequest->destination_postal_code)); ?>" placeholder="ZIP / Postal Code" class="input-field <?php $__errorArgs = ['destination_postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['destination_postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg mt-1.5"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="destination_city" class="form-label">City *</label>
                            <input type="text" id="destination_city" name="destination_city" value="<?php echo e(old('destination_city', $sourcingRequest->destination_city)); ?>" placeholder="City" class="input-field <?php $__errorArgs = ['destination_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <?php $__errorArgs = ['destination_city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg mt-1.5"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div>
                            <label for="destination_state" class="form-label">State</label>
                            <input type="text" id="destination_state" name="destination_state" value="<?php echo e(old('destination_state', $sourcingRequest->destination_state)); ?>" placeholder="State / Province" class="input-field <?php $__errorArgs = ['destination_state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__errorArgs = ['destination_state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg mt-1.5"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>
                
                <div class="mb-5">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="customer_email" value="<?php echo e(old('customer_email', $sourcingRequest->customer_email ?? '')); ?>" placeholder="email@example.com" class="input-field <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-msg mt-1.5"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>


                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                    <div class="md:col-span-1">
                        <label class="form-label">Phone Type</label>
                        <select name="customer_phone_type" class="input-field">
                            <option <?php if(old('customer_phone_type', $sourcingRequest->customer_phone_type) === 'Office'): echo 'selected'; endif; ?>>Office</option>
                            <option <?php if(old('customer_phone_type', $sourcingRequest->customer_phone_type) === 'Mobile'): echo 'selected'; endif; ?>>Mobile</option>
                            <option <?php if(old('customer_phone_type', $sourcingRequest->customer_phone_type) === 'Home'): echo 'selected'; endif; ?>>Home</option>
                            <option <?php if(old('customer_phone_type', $sourcingRequest->customer_phone_type) === 'Fax'): echo 'selected'; endif; ?>>Fax</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">WhatsApp Number *</label>
                        <div
                            x-data="{
                                openPhone: false, qPhone: '', hiPhone: -1,
                                selectedCode: '<?php echo e(old('whatsapp_country_code', $sourcingRequest->whatsapp_country_code ?? '+880')); ?>',
                                get allCodes() {
                                    return [
                                        {iso:'BD', c:'+880',n:'Bangladesh',f:'🇧🇩'}, {iso:'US', c:'+1',n:'United States/Canada',f:'🇺🇸'},
                                        {iso:'GB', c:'+44',n:'United Kingdom',f:'🇬🇧'}, {iso:'AU', c:'+61',n:'Australia',f:'🇦🇺'},
                                        {iso:'DE', c:'+49',n:'Germany',f:'🇩🇪'}, {iso:'FR', c:'+33',n:'France',f:'🇫🇷'},
                                        {iso:'IT', c:'+39',n:'Italy',f:'🇮🇹'}, {iso:'ES', c:'+34',n:'Spain',f:'🇪🇸'},
                                        {iso:'NL', c:'+31',n:'Netherlands',f:'🇳🇱'}, {iso:'SE', c:'+46',n:'Sweden',f:'🇸🇪'},
                                        {iso:'NO', c:'+47',n:'Norway',f:'🇳🇴'}, {iso:'DK', c:'+45',n:'Denmark',f:'🇩🇰'},
                                        {iso:'CH', c:'+41',n:'Switzerland',f:'🇨🇭'}, {iso:'AE', c:'+971',n:'UAE',f:'🇦🇪'},
                                        {iso:'QA', c:'+974',n:'Qatar',f:'🇶🇦'}, {iso:'SA', c:'+966',n:'Saudi Arabia',f:'🇸🇦'},
                                        {iso:'SG', c:'+65',n:'Singapore',f:'🇸🇬'}, {iso:'MY', c:'+60',n:'Malaysia',f:'🇲🇾'},
                                        {iso:'JP', c:'+81',n:'Japan',f:'🇯🇵'}, {iso:'KR', c:'+82',n:'South Korea',f:'🇰🇷'},
                                        {iso:'IN', c:'+91',n:'India',f:'🇮🇳'}, {iso:'PK', c:'+92',n:'Pakistan',f:'🇵🇰'},
                                        {iso:'LK', c:'+94',n:'Sri Lanka',f:'🇱🇰'}, {iso:'NZ', c:'+64',n:'New Zealand',f:'🇳🇿'},
                                        {iso:'ZA', c:'+27',n:'South Africa',f:'🇿🇦'}, {iso:'BR', c:'+55',n:'Brazil',f:'🇧🇷'},
                                        {iso:'MX', c:'+52',n:'Mexico',f:'🇲🇽'}, {iso:'AR', c:'+54',n:'Argentina',f:'🇦🇷'},
                                        {iso:'CL', c:'+56',n:'Chile',f:'🇨🇱'}, {iso:'CO', c:'+57',n:'Colombia',f:'🇨🇴'},
                                        {iso:'PE', c:'+51',n:'Peru',f:'🇵🇪'}, {iso:'VE', c:'+58',n:'Venezuela',f:'🇻🇪'},
                                        {iso:'PT', c:'+351',n:'Portugal',f:'🇵🇹'}, {iso:'BE', c:'+32',n:'Belgium',f:'🇧🇪'},
                                        {iso:'AT', c:'+43',n:'Austria',f:'🇦🇹'}, {iso:'IE', c:'+353',n:'Ireland',f:'🇮🇪'},
                                        {iso:'FI', c:'+358',n:'Finland',f:'🇫🇮'}, {iso:'PL', c:'+48',n:'Poland',f:'🇵🇱'},
                                        {iso:'CZ', c:'+420',n:'Czech Republic',f:'🇨🇿'}, {iso:'HU', c:'+36',n:'Hungary',f:'🇭🇺'},
                                        {iso:'RO', c:'+40',n:'Romania',f:'🇷🇴'}, {iso:'BG', c:'+359',n:'Bulgaria',f:'🇧🇬'},
                                        {iso:'GR', c:'+30',n:'Greece',f:'🇬🇷'}, {iso:'TR', c:'+90',n:'Turkey',f:'🇹🇷'},
                                        {iso:'EG', c:'+20',n:'Egypt',f:'🇪🇬'}, {iso:'MA', c:'+212',n:'Morocco',f:'🇲🇦'},
                                        {iso:'NG', c:'+234',n:'Nigeria',f:'🇳🇬'}, {iso:'KE', c:'+254',n:'Kenya',f:'🇰🇪'},
                                        {iso:'GH', c:'+233',n:'Ghana',f:'🇬🇭'}, {iso:'TZ', c:'+255',n:'Tanzania',f:'🇹🇿'},
                                        {iso:'UG', c:'+256',n:'Uganda',f:'🇺🇬'}, {iso:'CN', c:'+86',n:'China',f:'🇨🇳'},
                                        {iso:'HK', c:'+852',n:'Hong Kong',f:'🇭🇰'}, {iso:'TW', c:'+886',n:'Taiwan',f:'🇹🇼'},
                                        {iso:'TH', c:'+66',n:'Thailand',f:'🇹🇭'}, {iso:'VN', c:'+84',n:'Vietnam',f:'🇻🇳'},
                                        {iso:'ID', c:'+62',n:'Indonesia',f:'🇮🇩'}, {iso:'PH', c:'+63',n:'Philippines',f:'🇵🇭'},
                                        {iso:'MM', c:'+95',n:'Myanmar',f:'🇲🇲'}, {iso:'KH', c:'+855',n:'Cambodia',f:'🇰🇭'},
                                        {iso:'IL', c:'+972',n:'Israel',f:'🇮🇱'}, {iso:'JO', c:'+962',n:'Jordan',f:'🇯🇴'},
                                        {iso:'LB', c:'+961',n:'Lebanon',f:'🇱🇧'}, {iso:'KW', c:'+965',n:'Kuwait',f:'🇰🇼'},
                                        {iso:'OM', c:'+968',n:'Oman',f:'🇴🇲'}, {iso:'BH', c:'+973',n:'Bahrain',f:'🇧🇭'},
                                        {iso:'RU', c:'+7',n:'Russia/Kazakhstan',f:'🇷🇺'}, {iso:'CA', c:'+1',n:'Canada',f:'🇨🇦'}
                                    ];
                                },
                                get opts() {
                                    if (!this.qPhone) return this.allCodes;
                                    const s = this.qPhone.toLowerCase();
                                    return this.allCodes.filter(c => c.n.toLowerCase().includes(s) || c.c.includes(s));
                                },
                                pick(c) { this.selectedCode = c.c; this.qPhone = ''; this.openPhone = false; this.hiPhone = -1; },
                                getSelected() { return this.allCodes.find(c => c.c === this.selectedCode) || this.allCodes[0]; }
                            }"
                            @click.away="openPhone = false; qPhone = '';"
                            @update-phone-country.window="
                                let match = allCodes.find(x => x.iso === $event.detail);
                                if (match) selectedCode = match.c;
                            "
                            class="relative flex gap-0 border-[1.5px] border-gray-200 rounded-2xl overflow-visible bg-gray-50 focus-within:bg-white focus-within:border-violet-500 focus-within:ring-4 focus-within:ring-violet-500/10 transition-all <?php $__errorArgs = ['whatsapp_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >
                            
                            <div class="relative flex-shrink-0 border-r border-gray-200">
                                <button type="button" @click="openPhone = !openPhone" class="h-full px-4 flex items-center gap-2 font-semibold text-gray-700 hover:text-violet-600 transition-colors">
                                    <span x-text="getSelected().f" class="text-lg"></span>
                                    <span x-text="getSelected().c" class="text-sm"></span>
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                
                                
                                <div x-show="openPhone" x-transition class="absolute top-full left-0 mt-2 w-64 bg-white border border-gray-200 rounded-2xl shadow-2xl z-50 overflow-hidden flex flex-col max-h-72">
                                    <div class="p-2 border-b border-gray-200 sticky top-0 bg-white z-10">
                                        <input type="text" x-model="qPhone" placeholder="Search country or code..." class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-violet-500 focus:border-transparent outline-none" @click.stop>
                                    </div>
                                    <div class="overflow-y-auto flex-1 p-1">
                                        <template x-for="(c, i) in opts" :key="c.c + c.n">
                                            <button type="button" @click="pick(c)" :class="c.c === selectedCode ? 'bg-violet-50 text-violet-700' : 'text-gray-700 hover:bg-gray-50'" class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-colors mb-0.5">
                                                <span x-text="c.f" class="text-base"></span>
                                                <span x-text="c.n" class="truncate flex-1"></span>
                                                <span x-text="c.c" class="font-mono text-xs text-slate-400"></span>
                                            </button>
                                        </template>
                                        <div x-show="opts.length === 0" class="px-4 py-3 text-sm text-slate-400 text-center">No countries found</div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="whatsapp_country_code" :value="selectedCode">
                            
                            <input
                                type="tel"
                                id="whatsapp_number"
                                name="whatsapp_number"
                                value="<?php echo e(old('whatsapp_number', $sourcingRequest->whatsapp_number)); ?>"
                                placeholder="1968524222"
                                class="w-full bg-transparent border-none px-4 py-3.5 text-sm text-gray-900 focus:ring-0 outline-none placeholder:text-slate-400"
                                required
                            >
                        </div>
                        <?php $__errorArgs = ['whatsapp_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="error-msg"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p class="text-xs text-slate-400 mt-2 pl-1">We'll reach out to this number on WhatsApp.</p>
                    </div>
                </div>
            </div>

            <hr class="border-white/10">

            
            <div>
                <?php
                    $oldProducts = old('items', old('products'));
                    if (!is_array($oldProducts) || empty($oldProducts)) {
                        $oldProducts = $sourcingRequest->items->map(function($item) {
                            return [
                                'id' => $item->id,
                                'description' => $item->product_description,
                                'quantity' => max(1, (int) ($item->quantity ?? 1)),
                                'link' => $item->product_link,
                                'image_url' => $item->product_image ? Storage::url($item->product_image) : null,
                                'status' => $item->status,
                                'rejection_reason' => $item->rejection_reason,
                            ];
                        })->toArray();
                    }
                    if (empty($oldProducts)) {
                        $oldProducts = [['description' => '', 'quantity' => 1, 'link' => '']];
                    }
                    $mappedProducts = array_values(array_map(function($p) {
                        return [
                            'id' => (string) ($p['id'] ?? uniqid('item_')),
                            'existing_id' => !empty($p['id']) && is_numeric($p['id']) ? (int) $p['id'] : null,
                            'desc' => (string) ($p['description'] ?? ''),
                            'qty' => max(1, (int) ($p['quantity'] ?? 1)),
                            'link' => (string) ($p['link'] ?? ''),
                            'image_url' => $p['image_url'] ?? null,
                            'status' => $p['status'] ?? null,
                            'rejection_reason' => $p['rejection_reason'] ?? null,
                            'needsDescription' => false,
                        ];
                    }, $oldProducts));
                ?>
                <script>
                    window.EDIT_SOURCING_PRODUCTS = <?php echo json_encode($mappedProducts, 15, 512) ?>;
                </script>
                <div
                    id="edit-products-manager"
                    x-data="{
                        products: window.EDIT_SOURCING_PRODUCTS || [],
                        editingId: null,
                        init() {
                            if (this.products.length > 0 && !this.products[0].desc) {
                                this.editingId = this.products[0].id;
                            }
                            const form = document.getElementById('sourcing-form');
                            if (form) {
                                form.addEventListener('submit', (e) => {
                                    const missing = this.products.find(p => !String(p.desc || '').trim());
                                    if (missing) {
                                        e.preventDefault();
                                        missing.needsDescription = true;
                                        this.editingId = missing.id;
                                        this.$nextTick(() => {
                                            const idx = this.products.indexOf(missing);
                                            const el = document.getElementById('edit_product_desc_' + idx);
                                            if (el) {
                                                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                                el.focus();
                                            }
                                        });
                                    }
                                }, true);
                            }
                        },
                        addProduct() {
                            const id = 'new_' + Date.now().toString();
                            this.products.push({ id, existing_id: null, desc: '', qty: 1, link: '', image_url: null, status: null, rejection_reason: null, needsDescription: false });
                            this.editingId = id;
                        },
                        editProduct(id) {
                            this.editingId = id;
                        },
                        removeProduct(id) {
                            if (this.products.length > 1) {
                                this.products = this.products.filter(p => p.id !== id);
                            }
                        },
                        copyProduct(product) {
                            const id = 'copy_' + Date.now().toString();
                            this.products.push({ id, existing_id: null, desc: product.desc, qty: product.qty || 1, link: product.link, image_url: null, status: null, rejection_reason: null, needsDescription: false });
                        },
                        closeProduct(product) {
                            if (product && !String(product.desc || '').trim()) {
                                product.needsDescription = true;
                                return;
                            }
                            if (product) product.needsDescription = false;
                            this.editingId = null;
                        },
                        previewImg(e, idx) {
                            const file = e.target.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = (evt) => {
                                    document.getElementById('upload-placeholder-' + idx).classList.add('hidden');
                                    document.getElementById('upload-preview-' + idx).classList.remove('hidden');
                                    document.getElementById('preview-img-' + idx).src = evt.target.result;
                                    document.getElementById('preview-name-' + idx).textContent = file.name;
                                };
                                reader.readAsDataURL(file);
                            }
                        },
                        clearImg(idx) {
                            document.getElementById('product_image_' + idx).value = '';
                            document.getElementById('upload-placeholder-' + idx).classList.remove('hidden');
                            document.getElementById('upload-preview-' + idx).classList.add('hidden');
                            if (this.products[idx]) {
                                this.products[idx].image_url = null;
                            }
                        }
                    }">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-xs font-bold text-[#0B1A3B] uppercase tracking-widest flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-[#0B1A3B] text-white flex items-center justify-center text-[10px] font-bold">2</span>
                            Product Details
                        </h3>
                        <span class="text-xs font-medium text-slate-500" x-text="products.length + (products.length === 1 ? ' item' : ' items')"></span>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(product, index) in products" :key="product.id">
                            <div class="bg-white border border-slate-200 p-5 rounded-xl relative">

                                <!-- SUMMARY VIEW (Collapsed) -->
                                <div x-show="editingId !== product.id" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div class="flex-1 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 text-sm text-slate-700">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="font-bold text-slate-400 whitespace-nowrap" x-text="(index + 1) + '.'"></span>
                                            <span class="font-semibold text-slate-800 line-clamp-2" :class="{'line-through text-slate-400': product.status === 'rejected'}" x-text="product.desc || 'Unnamed Product'"></span>
                                            <span class="bg-slate-100 text-slate-600 text-[11px] font-semibold px-2 py-0.5 rounded shrink-0" x-text="'×' + (product.qty || 1)"></span>
                                            <template x-if="product.status === 'rejected'">
                                                <span class="bg-red-100 text-red-600 text-[10px] font-bold px-2 py-0.5 rounded shrink-0">REJECTED</span>
                                            </template>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 self-start md:self-auto shrink-0">
                                        <button type="button" @click="editProduct(product.id)" class="text-xs font-semibold text-[#1652C5] hover:text-[#1243a3] bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">Edit</button>
                                        <button type="button" @click="copyProduct(product)" class="text-xs font-semibold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition-colors">Copy</button>
                                        <button type="button" x-show="products.length > 1" @click="removeProduct(product.id)" class="text-xs font-semibold text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">Remove</button>
                                    </div>
                                </div>

                                <!-- EDIT VIEW (Expanded) -->
                                <div x-show="editingId === product.id" x-transition.opacity>
                                    <input type="hidden" :name="'items['+index+'][id]'" :value="product.existing_id || ''" :disabled="!product.existing_id">
                                    <div class="mb-4 flex items-center justify-between">
                                        <div class="flex items-center gap-2 text-xs font-bold text-slate-500 uppercase tracking-widest">
                                            Product <span x-text="index + 1"></span>
                                        </div>
                                    </div>

                                    
                                    <template x-if="product.status === 'rejected'">
                                        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-3 rounded-xl text-sm">
                                            <strong>Rejected:</strong> <span x-text="product.rejection_reason || 'No reason provided.'"></span>
                                        </div>
                                    </template>
                                    <div class="mb-4">
                                        <label class="form-label">Product Description *</label>
                                        <textarea
                                            :id="'edit_product_desc_' + index"
                                            :name="'items['+index+'][description]'"
                                            x-model="product.desc"
                                            @input="if (String(product.desc || '').trim()) product.needsDescription = false"
                                            rows="2"
                                            placeholder="Include brand, size, color, or store name..."
                                            class="input-field resize-none bg-slate-50 focus:bg-white"
                                        ></textarea>
                                        <div x-show="product.needsDescription" x-transition class="mt-2 flex items-start gap-2 rounded-lg bg-blue-50 border border-blue-200 px-3 py-2 text-xs text-slate-700">
                                            <svg class="w-4 h-4 text-[#1652C5] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>Please add a short product description before saving.</span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                        
                                        <div class="md:col-span-3">
                                            <label class="form-label">Quantity *</label>
                                            <input
                                                type="number"
                                                min="1"
                                                max="9999"
                                                :name="'items['+index+'][quantity]'"
                                                x-model.number="product.qty"
                                                class="input-field bg-slate-50 focus:bg-white"
                                            >
                                        </div>

                                        
                                        <div class="md:col-span-5">
                                            <label class="form-label">Product Link <span class="text-slate-400 font-normal">(optional)</span></label>
                                            <div class="relative">
                                                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                                <input
                                                    type="text"
                                                    :name="'items['+index+'][link]'"
                                                    x-model="product.link"
                                                    placeholder="https://..."
                                                    class="input-field input-with-icon-left bg-slate-50 focus:bg-white"
                                                >
                                            </div>
                                        </div>

                                        
                                        <div class="md:col-span-4">
                                            <label class="form-label">Product Image <span class="text-slate-400 font-normal">(optional)</span></label>
                                            <div
                                                class="upload-zone relative p-2.5 text-center border-2 border-dashed border-slate-300 rounded-xl cursor-pointer hover:border-[#1652C5] hover:bg-blue-50 transition-all bg-slate-50"
                                                @click="document.getElementById('product_image_'+index).click()"
                                            >
                                                <div :id="'upload-placeholder-'+index" :class="{'hidden': product.image_url}">
                                                    <p class="text-xs font-semibold text-slate-600 flex items-center justify-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> Upload image</p>
                                                </div>
                                                <div :id="'upload-preview-'+index" :class="{'hidden': !product.image_url}" class="flex items-center justify-between gap-2 text-left">
                                                    <img :id="'preview-img-'+index" :src="product.image_url" alt="Preview" class="w-9 h-9 rounded-md object-cover border border-slate-200">
                                                    <p :id="'preview-name-'+index" class="text-[10px] text-slate-500 font-medium truncate flex-1" x-text="product.image_url ? 'Existing Image' : ''"></p>
                                                    <button type="button" @click.stop="clearImg(index)" class="text-xs text-red-500 font-semibold hover:bg-red-50 p-1 rounded transition-colors">Clear</button>
                                                </div>
                                            </div>
                                            <input type="file" :id="'product_image_'+index" :name="'items['+index+'][image]'" accept="image/*" class="hidden" @change="previewImg($event, index)">
                                        </div>
                                    </div>

                                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                        <button type="button" x-show="products.length > 1" @click="removeProduct(product.id)" class="text-xs font-semibold text-red-600 hover:text-red-700 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Remove Product
                                        </button>
                                        <div x-show="products.length <= 1"></div>

                                        <button type="button" @click="closeProduct(product)" class="text-xs font-semibold text-white bg-[#0B1A3B] hover:bg-slate-800 px-4 py-2 rounded-lg transition-colors">
                                            Done Editing Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button type="button" @click="addProduct()" class="flex items-center gap-2 text-xs font-semibold text-[#0B1A3B] hover:bg-slate-100 bg-white border border-slate-300 rounded-lg px-4 py-2 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Another Product
                        </button>
                    </div>
                </div>
            </div>

            
            <div class="pt-2">
                <button type="submit" id="submit-btn" class="submit-btn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Confirm & Save Changes
                </button>
            </div>
        </form>
    </div>
</section>

<?php $__env->startPush('scripts'); ?>
<script>
window.SOURCING_COUNTRIES = <?php echo json_encode($countries->map(fn($c) => ['name' => $c->country_name, 'code' => $c->country_code])->values(), 512) ?>;

// Show loading state on submit only if validation passed
document.getElementById('sourcing-form').addEventListener('submit', function(e) {
    if (e.defaultPrevented) return;
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = `<svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...`;
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/sourcing/edit.blade.php ENDPATH**/ ?>