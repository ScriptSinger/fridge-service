import assert from "node:assert/strict";
import test from "node:test";
import leadForm from "../../resources/js/components/leadForm.js";

function setup(t, intent) {
    const form = leadForm({ intent });
    const events = [];
    form.$dispatch = (...args) => events.push(args);
    globalThis.document = { cookie: "" };
    globalThis.axios = { post: t.mock.fn(async () => ({ data: { success: true, id: 17 } })) };
    t.after(() => {
        delete globalThis.document;
        delete globalThis.axios;
    });
    return { form, events };
}

for (const intent of ["repair", "consultation"]) {
    test(`${intent}: one start and one confirmed lead without contact data`, async (t) => {
        const { form, events } = setup(t, intent);
        const input = (name, value, isTrusted = true) =>
            form.start({ isTrusted, target: { name, value } });

        input("phone", "+7 (___) ___-__-__");
        input("phone", "+7 (900) 000-00-00", false);
        input("name", " ");
        assert.deepEqual(events, []);

        form.form.phone = "+7 (900) 000-00-00";
        form.form.name = "Тест";
        input("phone", form.form.phone);
        input("name", form.form.name);
        assert.deepEqual(events, [["lead-goal", `${intent}_request_start`]]);

        await Promise.all([form.submit(), form.submit()]);
        await form.submit();
        assert.equal(axios.post.mock.callCount(), 1);
        assert.equal(form.success, true);
        assert.deepEqual(events, [
            ["lead-goal", `${intent}_request_start`],
            ["lead-goal", `${intent}_request_success`],
        ]);
    });
}

test("errors and unconfirmed responses allow retry without a success event", async (t) => {
    const { form, events } = setup(t, "repair");
    t.mock.method(console, "error", () => {});
    for (const status of [422, 500]) {
        axios.post.mock.mockImplementationOnce(async () => {
            throw { response: { status, data: { errors: { phone: ["invalid"] } } } };
        });
        await form.submit();
        assert.equal(form.success, false);
    }
    for (const data of [{ success: true }, { success: false, id: 17 }, "<html>"]) {
        axios.post.mock.mockImplementationOnce(async () => ({ data }));
        await form.submit();
        assert.equal(form.success, false);
    }
    assert.deepEqual(events, []);
    await form.submit();
    assert.deepEqual(events, [["lead-goal", "repair_request_success"]]);
});
