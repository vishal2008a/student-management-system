function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("collapsed");

    document.getElementById("todayDate").innerText =
        new Date().toDateString();
}

