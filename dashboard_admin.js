// variabel
const sidebar = document.querySelector(".sidebar");
const menuBtn = document.querySelector(".bi-list");
const content = document.querySelector(".content");
const profileIcon = document.getElementById("profileIcon");
const profileMenu = document.getElementById("profileMenu");
const btnAdd = document.getElementById("btnAddOrder");
const add = document.getElementById("popAddOrder");
const btnClose = document.getElementById("closeAdd");
const selectAdd = document.getElementById("addSelect");
const otherBox = document.getElementById("otherAdd");
const update = document.getElementById("popUpdateOrder");
const closeUpdate = document.getElementById("closeUpdate");
const selectUpdate = document.getElementById("updateSelect");
const otherUpdate = document.getElementById("otherupdate");
const otherInput = document.getElementById("upd_detail");
const btnUpdate = document.querySelectorAll(".btn-update");
const cancel = document.getElementById("cancel-btn");
const updCancel = document.getElementById("cancel-update");
const deleteCancel = document.getElementById("cancel-delete");

const trash = document.getElementById("popUpDeleteOrder");
const closeDelete = document.getElementById("closeDelete");

menuBtn.addEventListener("click", () => {
  sidebar.classList.toggle("hide");

  // menyesuaikan konten
  if (sidebar.classList.contains("hide")) {
    content.style.marginLeft = "60px";
  } else {
    content.style.marginLeft = "220px";
  }
});

// menu toggle

profileIcon.addEventListener("click", (e) => {
  e.preventDefault();
  profileMenu.style.display =
    profileMenu.style.display === "block" ? "none" : "block";
});

// add overlay
btnAdd.onclick = () => add.classList.add("open");
btnClose.onclick = () => add.classList.remove("open");
cancel.onclick = () => add.classList.remove("open");

document.addEventListener("DOMContentLoaded", () => {
  const nameInput = document.getElementById("fname");
  const nameError = document.getElementById("nameError");
  const deviceInput = document.getElementById("fdevice");
  const deviceError = document.getElementById("deviceError");
  const otherError = document.getElementById("otherError");
  const otherInput = document.getElementById("fother");
  const addForm = document.querySelector(".add-body");

  function isInvalidName(value) {
    return /^\d+$/.test(value) || !/^[A-Za-z]/.test(value);
  }

  function isInvalidDevice(value) {
    return /^\d+$/.test(value) || !/^[A-Za-z]/.test(value);
  }

  function isInvalidOther(value) {
    return /^\d+$/.test(value) || !/^[A-Za-z]/.test(value);
  }

  addForm.addEventListener("submit", function (e) {
    let hasError = false;

    if (isInvalidName(nameInput.value.trim())) {
      nameError.style.display = "block";
      hasError = true;
    }

    if (isInvalidDevice(deviceInput.value.trim())) {
      deviceError.style.display = "block";
      hasError = true;
    }

    if (selectAdd.value === "Other") {
      if (isInvalidOther(otherInput.value.trim())) {
        otherError.style.display = "block";
        hasError = true;
      }
    }

    if (hasError) {
      e.preventDefault();
    }
  });
});

add.addEventListener("click", (e) => {
  if (e.target === add) {
    add.classList.remove("open");
  }
});

selectAdd.addEventListener("change", () => {
  if (selectAdd.value === "Other") {
    otherAdd.style.display = "flex";
  } else {
    otherAdd.style.display = "none";
    otherAdd.value = "";
    otherAdd.style.display = "none";
  }
});

// update overlay
btnUpdate.forEach((btn) => {
  btn.addEventListener("click", () => {
    const issue_type = btn.dataset.issue_type;

    document.getElementById("upd_id").value = btn.dataset.id;
    document.getElementById("upd_name").value = btn.dataset.name;
    document.getElementById("upd_device").value = btn.dataset.device;
    document.getElementById("updateSelect").value = issue_type;
    document.getElementById("upd_detail").value = btn.dataset.issue_detail;
    document.getElementById("cost_update").value = btn.dataset.cost;
    document.getElementById("upd_status").value = btn.dataset.status;

    if (issue_type === "Other") {
      otherUpdate.style.display = "flex";
      otherInput.required.required = true;
    } else {
      otherBox.style.display = "none";
      otherInput.required = false;
      otherInput.value = "";
    }

    update.classList.add("open");
  });
});

selectUpdate.addEventListener("change", () => {
  if (selectUpdate.value === "Other") {
    otherUpdate.style.display = "flex";
    otherInput.required = true;
  } else {
    otherUpdate.style.display = "none";
    otherInput.required = false;
    otherInput.value = "";
  }
});

closeUpdate.onclick = () => update.classList.remove("open");
updCancel.onclick = () => update.classList.remove("open");
update.addEventListener("click", (e) => {
  if (e.target === update) {
    update.classList.remove("open");
  }
});

// delete overlay
document.querySelectorAll(".btn-delete").forEach((btn) => {
  btn.onclick = () => {
    document.getElementById("del_id").value = btn.dataset.id;
    trash.classList.add("popup");
  };
});
closeDelete.onclick = () => trash.classList.remove("popup");
deleteCancel.onclick = () => trash.classList.remove("popup");

trash.addEventListener("click", (e) => {
  if (e.target === trash) {
    trash.classList.remove("popup");
  }
});
