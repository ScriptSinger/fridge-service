import { getUtmParams } from "../lib/utm.js";

export default (payload = {}) => ({
    form: {
        name: "",
        phone: "",
        comment: "",
        privacy_policy: false,
    },

    started: false,
    loading: false,
    success: false,
    errors: {},
    submissionError: "",

    trackGoal(stage) {
        if (["repair", "consultation"].includes(payload.intent)) {
            this.$dispatch("lead-goal", `${payload.intent}_request_${stage}`);
        }
    },

    start(event) {
        // Маска телефона сама генерирует input. Учитываем только ввод пользователя.
        if (this.started || !event.isTrusted) return;

        const { name, value } = event.target;
        if (!value.trim()) return;
        // Код страны +7 уже есть в пустой маске.
        if (name === "phone" && value.replace(/\D/g, "").length < 2) return;

        this.started = true;
        this.trackGoal("start");
    },

    async submit() {
        if (this.loading || this.success) return;

        this.loading = true;
        this.errors = {};
        this.submissionError = "";

        try {
            // POST-запрос через Axios (он уже подключён в bootstrap.js)
            const { data } = await axios.post("/api/leads", {
                ...this.form, // поля формы
                ...payload, // leadable_type, leadable_id
                ...getUtmParams(), // из cookie, поставленной TrackUTM
            });

            if (data?.success !== true || !data.id) {
                throw new Error("Сервер не подтвердил создание заявки");
            }

            this.success = true;
            // очищаем форму
            this.form.name = "";
            this.form.phone = "";
            this.form.comment = "";
            this.form.privacy_policy = false;
            this.trackGoal("success");
        } catch (err) {
            // Если валидация не прошла
            if (err.response?.status === 422) {
                this.errors = err.response.data.errors || {};
            } else {
                this.submissionError =
                    "Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам.";
                console.error(err);
            }
        } finally {
            this.loading = false;
        }
    },
});
