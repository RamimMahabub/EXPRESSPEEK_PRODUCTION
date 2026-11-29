import os
import sys
import json
import argparse
import googleapiclient.discovery
from google.oauth2 import service_account

CARRIER_FOLDERS = {
    'dhl': '10Kvmjo8QMYeiQalS04vNXpjhOZRPBB6u',
    'ups': '1sSFaxUQlGYyCwV9piSeqrWG2MZWPoKtx',
    'tge': '1jVTiSpC5QDMHJdVPf0p6Cj08h5ZYXZBG',
    'aramex': '19Yxfk4Cv1sLt8DGQIlBSuR79UJRF0hb5',
    'fedex': '1QSy4R7XqHmQiGe5SUnzdbxq_ncrLEjx-',
    'master': '1EcugBVm_W12cMjG4_Dk3oOzi95AuutZJ',
    'ocs': '1s_ydT6U2-dpBRWHZadK3A4ddyJ1JUlLw',
}


def download_file(drive_service, file_id, dest_path):
    os.makedirs(os.path.dirname(dest_path), exist_ok=True)
    request = drive_service.files().get_media(fileId=file_id)
    content = request.execute()
    with open(dest_path, 'wb') as f:
        f.write(content)


def list_folder_files(drive_service, folder_id):
    query = f"'{folder_id}' in parents and trashed = false"
    res = drive_service.files().list(
        q=query,
        fields="files(id, name, mimeType, modifiedTime)"
    ).execute()
    return res.get('files', [])


def main():
    parser = argparse.ArgumentParser(description="Download all carrier rate files from Google Drive")
    parser.add_argument('--credentials', required=True, help="Path to Google service account credentials JSON")
    parser.add_argument('--output-dir', required=True, help="Directory to save downloaded files")
    args = parser.parse_args()

    if not os.path.exists(args.credentials):
        print(json.dumps({"error": f"Credentials file not found: {args.credentials}"}))
        sys.exit(1)

    creds = service_account.Credentials.from_service_account_file(args.credentials)
    drive_service = googleapiclient.discovery.build('drive', 'v3', credentials=creds)

    out_dir = os.path.abspath(args.output_dir)
    os.makedirs(out_dir, exist_ok=True)

    file_map = {}

    # 1. DHL
    dhl_files = list_folder_files(drive_service, CARRIER_FOLDERS['dhl'])
    for f in dhl_files:
        name_lower = f['name'].lower()
        if 'zone' in name_lower and name_lower.endswith('.xlsx'):
            path = os.path.join(out_dir, 'dhl_zone.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['dhl_zone'] = path
        elif name_lower.endswith('.xlsx') and 'zone' not in name_lower:
            path = os.path.join(out_dir, 'dhl_rate.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['dhl_rate'] = path

    # 2. UPS
    ups_files = list_folder_files(drive_service, CARRIER_FOLDERS['ups'])
    for f in ups_files:
        if f['name'].lower().endswith('.xlsx'):
            path = os.path.join(out_dir, 'ups.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['ups'] = path
            break

    # 3. TGE
    tge_files = list_folder_files(drive_service, CARRIER_FOLDERS['tge'])
    for f in tge_files:
        if f['name'].lower().endswith('.xlsx'):
            path = os.path.join(out_dir, 'tge.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['tge'] = path
            break

    # 4. ARAMEX
    aramex_files = list_folder_files(drive_service, CARRIER_FOLDERS['aramex'])
    for f in aramex_files:
        nl = f['name'].lower()
        if 'zone' in nl and nl.endswith('.xlsx'):
            path = os.path.join(out_dir, 'aramex_zone.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['aramex_zone'] = path
        elif ('10 kg' in nl or '1 10' in nl or 'upto10' in nl) and nl.endswith('.xlsx'):
            path = os.path.join(out_dir, 'aramex_upto10.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['aramex_upto10'] = path
        elif 'special' in nl and nl.endswith('.xlsx'):
            path = os.path.join(out_dir, 'aramex_above10.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['aramex_above10'] = path

    # 5. FEDEX
    fedex_files = list_folder_files(drive_service, CARRIER_FOLDERS['fedex'])
    for f in fedex_files:
        nl = f['name'].lower()
        if 'zone' in nl and nl.endswith('.xlsx'):
            path = os.path.join(out_dir, 'fedex_zone.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['fedex_zone'] = path
        elif ('1 to 10' in nl or 'below' in nl) and nl.endswith('.xlsx'):
            path = os.path.join(out_dir, 'fedex_below10.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['fedex_below10'] = path
        elif ('10 to 70' in nl or 'above' in nl) and nl.endswith('.xlsx'):
            path = os.path.join(out_dir, 'fedex_above10.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['fedex_above10'] = path

    # 6. MASTER
    master_files = list_folder_files(drive_service, CARRIER_FOLDERS['master'])
    for f in master_files:
        if f['name'].lower().endswith('.xlsx'):
            path = os.path.join(out_dir, 'master.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['master'] = path
            break

    # 7. OCS
    ocs_files = list_folder_files(drive_service, CARRIER_FOLDERS['ocs'])
    for f in ocs_files:
        if f['name'].lower().endswith('.xlsx'):
            path = os.path.join(out_dir, 'ocs.xlsx')
            download_file(drive_service, f['id'], path)
            file_map['ocs'] = path
            break

    print(json.dumps(file_map))


if __name__ == '__main__':
    main()
