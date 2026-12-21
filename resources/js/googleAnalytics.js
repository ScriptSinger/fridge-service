export default function initGoogleAnalytics(measurementId) {
    if (!/^G-[A-Z0-9]+$/.test(measurementId)) return;

    const track = (name, params = {}) => {
        try {
            window.gtag?.("event", name, { send_to: measurementId, ...params });
        } catch {
            // Сбой счётчика не должен мешать отправке формы или звонку.
        }
    };

    window.addEventListener("lead-goal", ({ detail }) => {
        if (detail === "repair_request_success") {
            track("generate_lead", { form_type: "repair" });
        } else if (detail === "consultation_request_success") {
            track("generate_lead", { form_type: "consultation" });
        }
    });

    document.addEventListener("click", ({ target }) => {
        if (target.closest?.('a[data-contact-channel="phone"][href^="tel:"]')) {
            track("phone_click");
        }
    });
}
