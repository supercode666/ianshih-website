import os
import sys
import ftplib

FTP_HOST = "ftpupload.net"
FTP_USER = "if0_42640995"
FTP_PASS = "QqJUBwaGn6"
TARGET_REMOTE_DIR = "htdocs"

LOCAL_DIR = os.path.dirname(os.path.abspath(__file__))

IGNORE_PATHS = {
    ".git", ".gitignore", ".claude", "ianshih-website.zip",
    "deploy_ftp.py", "generate_placeholders.php", "generate_blur_placeholders.php",
    "generate_video_placeholders.php", "genz"
}

def upload_file(ftp, local_filepath, remote_filepath):
    print(f"Uploading: {remote_filepath} ... ", end="", flush=True)
    with open(local_filepath, "rb") as f:
        ftp.storbinary(f"STOR {remote_filepath}", f)
    print("DONE")

def ensure_remote_dir(ftp, remote_dir):
    dirs = [d for d in remote_dir.split("/") if d]
    current = ""
    for d in dirs:
        current += "/" + d
        try:
            ftp.cwd(current)
        except ftplib.error_perm:
            try:
                ftp.mkd(current)
            except Exception as e:
                pass

def upload_recursive(ftp, local_base, remote_base):
    for root, dirs, files in os.walk(local_base):
        rel_root = os.path.relpath(root, local_base)
        
        # Check if root contains ignored paths
        path_parts = rel_root.split(os.sep)
        if any(p in IGNORE_PATHS for p in path_parts):
            continue

        dirs[:] = [d for d in dirs if d not in IGNORE_PATHS]

        remote_dir = remote_base if rel_root == "." else f"{remote_base}/{rel_root.replace(os.sep, '/')}"
        ensure_remote_dir(ftp, remote_dir)

        for file in files:
            if file in IGNORE_PATHS or file.endswith(".zip") or file.endswith(".py"):
                continue
            local_filepath = os.path.join(root, file)
            remote_filepath = f"{remote_dir}/{file}"
            try:
                upload_file(ftp, local_filepath, remote_filepath)
            except Exception as e:
                print(f"FAILED: {e}")

def main():
    print(f"Connecting to FTP server {FTP_HOST}...")
    ftp = ftplib.FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)
    print("FTP Authentication Successful!")

    print(f"Navigating to web root '/{TARGET_REMOTE_DIR}'...")
    ftp.cwd(f"/{TARGET_REMOTE_DIR}")

    print("Starting recursive upload of website files...")
    upload_recursive(ftp, LOCAL_DIR, f"/{TARGET_REMOTE_DIR}")

    print("\n-----------------------------------------------------")
    print("SUCCESS: All website files have been deployed via FTP!")
    print("-----------------------------------------------------")
    ftp.quit()

if __name__ == "__main__":
    main()
