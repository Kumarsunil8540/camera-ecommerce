const modal = document.getElementById("modal");
const modalImg = document.getElementById("modalImg");
const modalTitle = document.getElementById("modalTitle");
const modalDate = document.getElementById("modalDate");
const modalLocation = document.getElementById("modalLocation");
const modalClient = document.getElementById("modalClient");
const modalDesc = document.getElementById("modalDesc");

document.querySelectorAll(".item").forEach(item => {
    item.addEventListener("click", () => {
        modal.style.display = "flex";
        modalImg.src = item.dataset.url;

        if (item.dataset.type === "event_photo") {
            modalTitle.innerText = "Event Photo";
            modalDate.innerText = item.dataset.date || "Not Available";
            modalLocation.innerText = item.dataset.location || "Not Available";
            modalClient.innerText = item.dataset.client || "Not Available";
            modalDesc.innerText = "This photo belongs to event: " + (item.dataset.event || "Unknown Event");
        } else {
            modalTitle.innerText = "Manual Upload";
            modalDate.innerText = "Not an event";
            modalLocation.innerText = "Not applicable";
            modalClient.innerText = "Not applicable";
            modalDesc.innerText = item.dataset.desc || "No Description Added";
        }
    });
});

document.getElementById("closeBtn").onclick = () => {
    modal.style.display = "none";
};

window.onclick = (e) => {
    if (e.target === modal) modal.style.display = "none";
};
