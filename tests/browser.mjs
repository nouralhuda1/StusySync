import { chromium } from "@playwright/test";
import assert from "node:assert/strict";
const browser = await chromium.launch({ channel: "chrome", headless: true });
try {
    const p = await browser.newPage({ baseURL: "http://127.0.0.1:8127" });
    p.setDefaultTimeout(4500);
    const errors = [];
    p.on("pageerror", (e) => errors.push(e.message));
    p.on("console", (m) => {
        if (m.type() === "error") errors.push(m.text());
    });
    await p.goto("/login");
    await p.fill("[name=email]", process.env.DEMO_EMAIL);
    await p.fill("[name=password]", process.env.DEMO_PASSWORD);
    await p.click(".primary");
    await p.waitForURL("http://127.0.0.1:8127/");
    for (const width of [1440, 820, 390]) {
        await p.setViewportSize({ width, height: 940 });
        for (const url of [
            "/",
            "/matrix",
            "/calendar",
            "/timer",
            "/analytics",
            "/courses",
            "/settings",
        ]) {
            const r = await p.goto(url);
            assert.equal(r.status(), 200);
            await p.waitForSelector(".bell svg");
            if (url === "/")
                await p.screenshot({ path: "/tmp/sync" + width + ".png" });
            const overflow = await p.evaluate(
                () => document.documentElement.scrollWidth - innerWidth,
            );
            if (overflow > 0) errors.push([url, width, overflow]);
        }
    }
    await p.goto("/matrix");
    await p.click(".task");
    assert.ok(await p.inputValue("#task [name=title]"));
    await p.click("#task [data-close]");
    await p.goto("/timer");
    if ((await p.textContent("#start")) === "Start focus") {
        await p.click("#start");
        await p.waitForSelector('#start:text("Pause")');
        await p.reload();
        await p.click('#start:text("Pause")');
        await p.waitForSelector('#start:text("Resume")');
        await p.click("#start");
        await p.waitForSelector('#start:text("Pause")');
        await p.click("#reset");
        await p.waitForSelector('#start:text("Start focus")');
    }
    assert.deepEqual(errors, []);
    console.log("Browser smoke tests passed");
} finally {
    await browser.close();
}
