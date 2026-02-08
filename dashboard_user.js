// variabel
const sidebar = document.querySelector(".sidebar");
const menuBtn = document.querySelector(".bi-list");
const content = document.querySelector(".content");
const profileIcon = document.getElementById("profileIcon");
const profileMenu = document.getElementById("profileMenu");
const selectAdd = document.getElementById("addSelect");
const otherAdd = document.getElementById("otherAdd");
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

// close profile menu
document.addEventListener("click", (e) => {
  if (!profileIcon.contains(e.target) && !profileMenu.contains(e.target)) {
    profileMenu.style.display = "none";
  }
});

// other select
selectAdd.addEventListener("change", () => {
  if (selectAdd.value === "Other") {
    otherAdd.style.display = "flex";
  } else {
    otherAdd.style.display = "none";
    otherAdd.value = "";
    otherAdd.style.display = "none";
  }
});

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

// delete
document.querySelectorAll(".btn-cancel").forEach((btn) => {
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
