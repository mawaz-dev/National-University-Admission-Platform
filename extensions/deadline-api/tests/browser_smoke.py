"""Verify real PHP-backed UI and capture screenshot."""
from pathlib import Path
from subprocess import Popen, DEVNULL
from urllib.request import urlopen
from time import sleep
import socket
from playwright.sync_api import sync_playwright, expect

root=Path(__file__).resolve().parents[1]/"public"
with socket.socket() as sock:
    sock.bind(("127.0.0.1",0))
    port=sock.getsockname()[1]
url=f"http://127.0.0.1:{port}/"
process=Popen(["php","-S",f"127.0.0.1:{port}","-t",str(root)],stdout=DEVNULL,stderr=DEVNULL)
try:
    for _ in range(50):
        try:
            with urlopen(url,timeout=1):break
        except OSError:sleep(.1)
    else:raise RuntimeError("PHP server did not start")
    with sync_playwright() as p:
        browser=p.chromium.launch(headless=True)
        page=browser.new_page(viewport={"width":1280,"height":900})
        errors=[]
        page.on("pageerror",lambda e:errors.append(str(e)))
        page.goto(url)
        expect(page.locator("#count")).to_have_text("5 example deadlines")
        page.locator("#state").select_option("upcoming")
        page.get_by_role("button",name="Search").click()
        expect(page.locator("#count")).to_have_text("3 example deadlines")
        page.locator("#query").fill("Northbridge")
        page.get_by_role("button",name="Search").click()
        expect(page.locator("#count")).to_have_text("2 example deadlines")
        page.locator("#query").fill("")
        page.locator("#state").select_option("all")
        page.get_by_role("button",name="Search").click()
        expect(page.locator("#count")).to_have_text("5 example deadlines")
        assert not errors,errors
        Path("artifacts").mkdir(exist_ok=True)
        page.screenshot(path="artifacts/browser.png",full_page=True)
        browser.close()
        print("PHP-backed browser interactions passed; screenshot captured.")
finally:
    process.terminate()
    process.wait(timeout=10)
