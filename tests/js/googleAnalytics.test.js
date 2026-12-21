import assert from "node:assert/strict";
import test from "node:test";
import initGoogleAnalytics from "../../resources/js/googleAnalytics.js";

function setup(t, id) {
    globalThis.window = new EventTarget();
    globalThis.document = new EventTarget();
    window.gtag = t.mock.fn();
    t.after(() => {
        delete globalThis.window;
        delete globalThis.document;
    });
    initGoogleAnalytics(id);
    return {
        events: () => window.gtag.mock.calls.map(call => call.arguments),
        goal: detail => window.dispatchEvent(new CustomEvent("lead-goal", { detail })),
        click: phone => {
            document.closest = selector => phone && selector === 'a[data-contact-channel="phone"][href^="tel:"]';
            document.dispatchEvent(new Event("click"));
        },
    };
}

test("GA4 routes only successful site leads and site phone clicks to its stream", t => {
    const { events, goal, click } = setup(t, "G-1234567890");
    goal("repair_request_start");
    goal("consultation_request_start");
    goal("unknown_request_success");
    window.dispatchEvent(new CustomEvent("chat-crm:action", { detail: { action: "phone_click" } }));
    click(false);
    assert.deepEqual(events(), []);
    goal("repair_request_success");
    goal("consultation_request_success");
    click(true);
    assert.deepEqual(events(), [
        ["event", "generate_lead", { send_to: "G-1234567890", form_type: "repair" }],
        ["event", "generate_lead", { send_to: "G-1234567890", form_type: "consultation" }],
        ["event", "phone_click", { send_to: "G-1234567890" }],
    ]);
});

test("no analytics script means no events even with an unrelated Google tag", t => {
    const { events, goal, click } = setup(t);
    goal("repair_request_success");
    click(true);
    assert.deepEqual(events(), []);
});
