function checkPassword() {
  let pwd = document.getElementById("password").value;
  let cpwd = document.getElementById("confirmpassword").value;
  let msg = document.getElementById("matchMessage");

  if (pwd === "" || cpwd === "") {
    msg.innerHTML = "";
    return;
  }

  if (pwd === cpwd) {
    msg.style.color = "green";
    msg.innerHTML = "Passwords match ✔";
  } else {
    msg.style.color = "red";
    msg.innerHTML = "Passwords do not match ✘";
  }
}
