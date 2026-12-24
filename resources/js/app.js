import {
    createIcons,
    GraduationCap,
    LayoutDashboard,
    CalendarDays,
    ListChecks,
    Timer,
    ChartNoAxesColumn,
    BookOpen,
    Settings,
    LogOut,
    Menu,
    Calendar,
    Bell,
    ChevronDown,
    Plus,
    ListTodo,
    CircleCheckBig,
    CalendarClock,
    Clock3,
    ArrowUpRight,
    FileText,
    ClipboardCheck,
    Flag,
    Expand,
    RotateCcw,
    ChevronLeft,
    ChevronRight,
    ArrowRight,
    Play,
    Pause,
} from "lucide";
import Chart from "chart.js/auto";
const icons = () =>
    createIcons({
        icons: {
            GraduationCap,
            LayoutDashboard,
            CalendarDays,
            ListChecks,
            Timer,
            ChartNoAxesColumn,
            BookOpen,
            Settings,
            LogOut,
            Menu,
            Calendar,
            Bell,
            ChevronDown,
            Plus,
            ListTodo,
            CircleCheckBig,
            CalendarClock,
            Clock3,
            ArrowUpRight,
            FileText,
            ClipboardCheck,
            Flag,
            Expand,
            RotateCcw,
            ChevronLeft,
            ChevronRight,
            ArrowRight,
            Play,
            Pause,
        },
    });
const $ = (s) => document.querySelector(s);
icons();
if ($(".toast")) setTimeout(() => $(".toast")?.remove(), 6000);
if (window.study) workspace(window.study);
function workspace(data) {
    document.addEventListener("click", (e) => {
        const b = e.target.closest("button");
        if (!e.target.closest("aside,.mobile"))
            document.body.classList.remove("opened");
        if (!b) return;
        const d = b.dataset;
        if ("close" in d) b.closest("dialog").close();
        if (d.open) $("#" + d.open).showModal();
        for (let kind of ["task", "course"]) {
            if (!(kind in d)) continue;
            if (kind === "task" && !data.courses.length) {
                alert("Create a course before adding a task.");
                openEditor("course", "");
                return;
            }
            openEditor(kind, d[kind], d.date);
        }
    });
    function openEditor(kind, id, date) {
        const dialog = $("#" + kind),
            form = dialog.querySelector(".edit"),
            remove = dialog.querySelector(".remove");
        const item = data[kind + "s"].find((x) => x.id == id);
        dialog.querySelector("h3").textContent =
            (item ? "Edit " : "Add ") + kind;
        form.reset();
        form.action = remove.action = "/" + kind + "s" + (item ? "/" + id : "");
        remove.hidden = !item;
        if (item)
            for (const el of form.elements)
                if (el.name in item) el.value = item[el.name] ?? "";
        if (date) form.elements.due.value = date;
        if (kind === "task")
            dialog.querySelector(".spent").textContent = item
                ? (item.study_sessions_sum_minutes || 0) +
                  " min studied · Urgency " +
                  item.urgency +
                  "/100"
                : "";
        dialog.showModal();
    }
    $(".filters")?.addEventListener("change", (e) => e.currentTarget.submit());
    const task = $("#task .edit").elements;
    task.progress.oninput = () =>
        (task.status.value =
            task.progress.value >= 100
                ? "Completed"
                : task.progress.value > 0
                  ? "In Progress"
                  : "Pending");
    task.status.onchange = () =>
        (task.progress.value =
            task.status.value === "Completed"
                ? 100
                : task.status.value === "Pending"
                  ? 0
                  : Math.min(99, task.progress.value));
    if ($("#chart")) {
        const bar = (label, key, color) => ({
            label,
            data: data.weeks.map((w) => w[key]),
            backgroundColor: color,
            borderRadius: 5,
            maxBarThickness: 24,
        });
        new Chart($("#chart"), {
            type: "bar",
            data: {
                labels: data.weeks.map((w) =>
                    new Date(w.week + "T12:00").toLocaleDateString("en-US", {
                        month: "short",
                        day: "numeric",
                    }),
                ),
                datasets: [
                    {
                        type: "line",
                        label: "Capacity",
                        data: data.weeks.map(() => data.capacity),
                        borderColor: "#f5a450",
                        borderWidth: 2,
                        borderDash: [5, 4],
                        pointRadius: 0,
                        backgroundColor: "#f5a450",
                    },
                    bar("Planned", "planned", "#7867eb"),
                    bar("Completed", "completed", "#64ccbb"),
                ],
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: "bottom",
                        labels: {
                            usePointStyle: true,
                            boxHeight: 7,
                            padding: 16,
                        },
                    },
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: "#edf0f7" },
                        ticks: { callback: (v) => v + "h" },
                    },
                },
            },
        });
    }
    const clock = $("#clock"),
        start = $("#start");
    let timer = data.state.timer,
        offset = data.state.now - Date.now(),
        busy = false,
        retry = 0;
    async function sync(action) {
        if (busy) return;
        busy = true;
        const before = Date.now();
        try {
            let payload = { action, token: timer?.start };
            if (action === "start")
                Object.assign(payload, Object.fromEntries(new FormData(clock)));
            const response = await fetch("/focus", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json();
            if (!response.ok) throw Error(result.message);
            offset = result.now - (before + Date.now()) / 2;
            const finished =
                timer &&
                !timer.rest &&
                (!result.timer || result.timer.rest) &&
                action !== "reset";
            timer = result.timer;
            if (
                finished &&
                !document.querySelector("dialog[open]") &&
                ["/", "/timer", "/analytics"].includes(location.pathname)
            )
                location.reload();
            render();
        } catch (err) {
            retry = Date.now() + 5000;
            if (action !== "sync") alert(err.message);
        } finally {
            busy = false;
        }
    }
    function render() {
        if (!clock || !start) return;
        const el = clock.elements;
        $("fieldset").disabled = !!timer;
        if (timer) {
            el.mode.value = timer.mode;
            el.task_id.value = timer.task_id;
            if (timer.mode !== "Pomodoro") {
                el.minutes.value = timer.minutes;
                el.break.value = timer.break;
            }
        }
        $("#lengths").hidden = el.mode.value === "Pomodoro" || !!timer?.rest;
        const label = !timer ? "Start focus" : timer.until ? "Pause" : "Resume";
        start.innerHTML =
            '<i data-lucide="' +
            (label === "Pause" ? "pause" : "play") +
            '"></i>' +
            label;
        icons();
        tick();
    }
    function tick() {
        const minutes =
            timer?.minutes ??
            (clock?.elements.mode.value === "Pomodoro"
                ? data.focus
                : Number(clock?.elements.minutes.value));
        const left = timer
            ? timer.until
                ? timer.until - Date.now() - offset
                : timer.left
            : minutes * 60000;
        if (timer && left <= 0 && Date.now() > retry) sync("sync");
        if (!clock) return;
        const seconds = Math.max(0, Math.ceil(left / 1000));
        $("#time").textContent = [Math.floor(seconds / 60), seconds % 60]
            .map((n) => String(n).padStart(2, "0"))
            .join(":");
        $(".ring").style.setProperty(
            "--fill",
            Math.max(0, left / (minutes * 60000)) * 360 + "deg",
        );
        $("#phase").textContent =
            timer && !timer.until
                ? "Paused"
                : timer?.rest
                  ? "Break"
                  : "Focus time";
    }
    if (clock) {
        clock.oninput = render;
        clock.onsubmit = (e) => {
            e.preventDefault();
            sync(!timer ? "start" : timer.until ? "pause" : "resume");
        };
        if (start)
            $("#reset").onclick = () => {
                if (timer) sync("reset");
                else {
                    clock.reset();
                    render();
                }
            };
        render();
    }
    setInterval(tick, 200);
    if (clock || timer) {
        sync("sync");
        setInterval(() => sync("sync"), 15000);
    }
    const perm = $("#permission");
    if (perm)
        perm.onclick = async () => {
            if (!("Notification" in window)) {
                perm.textContent = "Browser notifications unavailable";
                return;
            }
            const status = await Notification.requestPermission();
            perm.textContent =
                status === "granted"
                    ? "Browser notifications enabled"
                    : "Permission not granted · Check browser settings";
            notify();
        };
    async function notify() {
        if (!data.enabled) return;
        try {
            const alerts = await (
                await fetch("/alerts", {
                    headers: { Accept: "application/json" },
                })
            ).json();
            $(".bell b").hidden = !alerts.length;
            if (
                alerts.length !==
                document.querySelectorAll("#alerts .unread").length
            ) {
                const box = $("#alerts");
                box.querySelectorAll(".unread,.caught").forEach((n) =>
                    n.remove(),
                );
                box.querySelector("form").hidden = !alerts.length;
                for (const item of alerts) {
                    const line = document.createElement("p");
                    line.className = "notice unread";
                    line.textContent = "● " + item.message;
                    box.querySelector(".between").after(line);
                }
            }
            if (
                "Notification" in window &&
                Notification.permission === "granted"
            )
                for (const a of alerts) {
                    const key = "study-" + data.user + "-" + a.id;
                    if (!localStorage.getItem(key)) {
                        new Notification("StudySync", {
                            body: a.message,
                            tag: key,
                        });
                        localStorage.setItem(key, "1");
                    }
                }
        } catch {}
    }
    notify();
    setInterval(notify, 60000);
}
