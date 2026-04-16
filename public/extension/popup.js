const storage = chrome.storage.sync;

async function getConfig() {
    const cfg = await storage.get({ baseUrl: "http://localhost", token: "" });
    return cfg;
}

async function saveConfig() {
    const baseUrl = document.getElementById("baseUrl").value.trim();
    const token = document.getElementById("token").value.trim();
    await storage.set({ baseUrl, token });
}

async function api(path, method = "GET", body = null, withToken = false) {
    const cfg = await getConfig();
    const headers = { "Content-Type": "application/json" };

    if (withToken && cfg.token) {
        headers.Authorization = `Bearer ${cfg.token}`;
    }

    const res = await fetch(`${cfg.baseUrl}${path}`, {
        method,
        headers,
        body: body ? JSON.stringify(body) : undefined
    });

    if (!res.ok) {
        throw new Error(`HTTP ${res.status}`);
    }

    return res.json();
}

async function loadConfigToUI() {
    const cfg = await getConfig();
    document.getElementById("baseUrl").value = cfg.baseUrl;
    document.getElementById("token").value = cfg.token;
}

async function onSearch() {
    const query = document.getElementById("query").value.trim();
    const data = await api(`/api/ext/search?q=${encodeURIComponent(query)}`);
    const ul = document.getElementById("results");
    ul.innerHTML = "";
    (data.data || []).forEach(item => {
        const li = document.createElement("li");
        li.textContent = `${item.title} (${item.category || "N/A"})`;
        ul.appendChild(li);
    });
}

async function onAskAi() {
    const need = document.getElementById("need").value.trim();
    const data = await api("/api/ext/ask-ai", "POST", { need }, true);
    const ul = document.getElementById("askResults");
    ul.innerHTML = "";
    (data.data || []).forEach(item => {
        const li = document.createElement("li");
        li.textContent = `${item.title} - ${item.description || ""}`;
        ul.appendChild(li);
    });
}

async function onSmartFill() {
    const template = document.getElementById("template").value;
    const context = document.getElementById("context").value;
    let variables = {};

    try {
        variables = JSON.parse(document.getElementById("variables").value || "{}");
    } catch {
        alert("Variables must be valid JSON");
        return;
    }

    const data = await api("/api/ext/smart-fill", "POST", { template, variables, context }, true);
    document.getElementById("fillOutput").textContent = data.data ? .rendered || "";
}

async function onMe() {
    const data = await api("/api/ext/me", "GET", null, true);
    document.getElementById("meOutput").textContent = JSON.stringify(data.data, null, 2);
}

document.getElementById("saveConfig").addEventListener("click", async () => {
    await saveConfig();
    alert("Saved");
});
document.getElementById("searchBtn").addEventListener("click", () => onSearch().catch(e => alert(e.message)));
document.getElementById("askBtn").addEventListener("click", () => onAskAi().catch(e => alert(e.message)));
document.getElementById("fillBtn").addEventListener("click", () => onSmartFill().catch(e => alert(e.message)));
document.getElementById("meBtn").addEventListener("click", () => onMe().catch(e => alert(e.message)));

loadConfigToUI();