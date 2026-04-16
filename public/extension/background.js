chrome.runtime.onInstalled.addListener(async () => {
    const data = await chrome.storage.sync.get({ baseUrl: "", token: "" });

    if (!data.baseUrl) {
        await chrome.storage.sync.set({ baseUrl: "http://localhost" });
    }
});