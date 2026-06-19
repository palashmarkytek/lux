<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sendRequest = (type, data) => {
        fetch("<?= base_url() ?>api", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                id: "<?= $ad['display_id']; ?>",
                type,
                data
            })
        })
            .then(res => res.ok ? res.json() : Promise.reject(res.status))
            .then(data => type === "click" && data.status === "success" && (window.parent.location.href = data.data.href))
            .catch(console.error);
    };
    if ("<?= $ad['ad_id']; ?>") {
        document.body.addEventListener("click", ({ target }) => {
            if (["call_name", "logo"].includes(target.id)) {
                sendRequest("click", document.getElementById("click_org")?.value || "");
            }
        });
    }
    window.addEventListener("message", event => {
        if ("<?= $ad['ad_id']; ?>") {
            document.getElementById("call_image")?.appendChild(Object.assign(document.createElement("input"), {
                type: "hidden", id: "click_org", name: "click_org", value: event?.data || ""
            }));
            sendRequest("impression", event?.data || "");
        } else {
            const updateElementContent = (id, value) => {
                const el = document.getElementById(id);
                el && (el.tagName === 'IMG' ? el.src = value || '' : el.innerHTML = value || '');
            };
            ["value_propsition_1", "value_propsition_2", "value_propsition_3",
                "product_service_desc_1", "product_service_desc_2", "call_name", "logo"]
                .forEach(id => updateElementContent(id, event.data.find(f => f.name === id)?.value || null));
        }
    }, false);

</script>