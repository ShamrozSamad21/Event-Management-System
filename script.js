function goToEvents() {
    document.getElementById("events").scrollIntoView({
        behavior: "smooth"
    });
}

function selectEvent(id) {
    document.getElementById("event_id").value = id;
    document.getElementById("booking").scrollIntoView({
        behavior: "smooth"
    });
}