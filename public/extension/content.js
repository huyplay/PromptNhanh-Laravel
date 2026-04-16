(() => {
    if (document.getElementById("promptnhanh-ext-pill")) {
        return;
    }

    const btn = document.createElement("button");
    btn.id = "promptnhanh-ext-pill";
    btn.textContent = "PromptNhanh";
    btn.style.position = "fixed";
    btn.style.right = "16px";
    btn.style.bottom = "16px";
    btn.style.zIndex = "2147483647";
    btn.style.padding = "8px 12px";
    btn.style.borderRadius = "999px";
    btn.style.border = "none";
    btn.style.cursor = "pointer";
    btn.style.fontSize = "12px";
    btn.style.background = "#22d3ee";
    btn.style.color = "#082f49";
    btn.style.fontWeight = "700";

    btn.addEventListener("click", () => {
        window.open("https://promptnhanh.com/extension", "_blank");
    });

    document.body.appendChild(btn);
})();