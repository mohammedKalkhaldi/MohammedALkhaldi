var countDownDate = new Date("Feb 16, 2026 15:10:00").getTime();
var STORAGE_KEY = "ramadanContestEntries";

function getStoredEntries() {
  try {
    var savedEntries = localStorage.getItem(STORAGE_KEY);
    return savedEntries ? JSON.parse(savedEntries) : [];
  } catch (error) {
    return [];
  }
}

function saveEntries(entries) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(entries));
    return true;
  } catch (error) {
    return false;
  }
}

function updateCountdown() {
  var counter = document.querySelector("#countdown");
  if (!counter) {
    return;
  }

  var now = new Date().getTime();
  var distance = countDownDate - now;

  if (distance < 0) {
    counter.innerHTML = "لقد وصلت متأخر";
    return;
  }

  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);

  counter.innerHTML =
    days + " يوم " +
    hours + " ساعة " +
    minutes + " دقيقة " +
    seconds + " ثانية ";
}

function validateEntry(values) {
  var errors = {
    firstNameError: "",
    lastNameError: "",
    emailError: ""
  };

  if (!values.firstName) {
    errors.firstNameError = "يرجى ادخال الاسم الاول";
  }

  if (!values.lastName) {
    errors.lastNameError = "يرجى ادخال الاسم الاخير";
  }

  if (!values.email) {
    errors.emailError = "يرجى ادخال البريد";
  } else {
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(values.email)) {
      errors.emailError = "يرجى ادخال بريد صحيح";
    }
  }

  return errors;
}

function renderErrors(errors) {
  document.getElementById("firstNameError").textContent = errors.firstNameError;
  document.getElementById("lastNameError").textContent = errors.lastNameError;
  document.getElementById("emailError").textContent = errors.emailError;
}

function updateWinnerLabel() {
  var label = document.getElementById("demoModalLabel");
  if (!label) {
    return;
  }

  var entries = getStoredEntries();
  if (!entries.length) {
    label.textContent = "لا يوجد مشاركون حتى الآن";
    return;
  }

  var winner = entries[Math.floor(Math.random() * entries.length)];
  label.textContent = winner.firstName + " " + winner.lastName;
}

function setupForm() {
  var form = document.getElementById("contest-form");
  var successMessage = document.getElementById("formSuccess");

  if (!form) {
    return;
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    var formData = new FormData(form);
    var values = {
      firstName: formData.get("firstname").trim(),
      lastName: formData.get("lastname").trim(),
      email: formData.get("email").trim()
    };

    var errors = validateEntry(values);
    renderErrors(errors);

    if (errors.firstNameError || errors.lastNameError || errors.emailError) {
      if (successMessage) {
        successMessage.classList.add("d-none");
      }
      return;
    }

    var entries = getStoredEntries();
    entries.push({
      firstName: values.firstName,
      lastName: values.lastName,
      email: values.email,
      createdAt: new Date().toISOString()
    });

    if (saveEntries(entries) && successMessage) {
      successMessage.classList.remove("d-none");
    }

    form.reset();
  });
}

function setupWinnerModal() {
  var win = document.querySelector("#winner");
  var loader = document.getElementById("page-loader");
  var modalElement = document.getElementById("Modal");

  if (!win || !loader || !modalElement) {
    return;
  }

  var myModal = new bootstrap.Modal(modalElement, {
    keyboard: false
  });

  win.addEventListener("click", function () {
    loader.style.display = "flex";

    setTimeout(function () {
      loader.style.display = "none";
      updateWinnerLabel();
      myModal.show();
    }, 3000);
  });
}

updateCountdown();
setInterval(updateCountdown, 1000);
setupForm();
setupWinnerModal();
