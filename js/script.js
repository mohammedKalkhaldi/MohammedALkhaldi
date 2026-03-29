// العداد التنازلي
var countDownDate = new Date("Feb 23, 2026 15:20:00").getTime();

var x = setInterval(function() {

  var counter = document.querySelector("#countdown");
  if (!counter) return;

  var now = new Date().getTime();
  var distance = countDownDate - now;

  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);

  counter.innerHTML =
    days + " يوم " +
    hours + " ساعة " +
    minutes + " دقيقة " +
    seconds + " ثانية ";

  if (distance < 0) {
    clearInterval(x);
    counter.innerHTML = "لقد وصلت متأخر";
  }
}, 1000);


// اختيار الرابح
const win = document.querySelector("#winner");
const loader = document.getElementById("page-loader");
const modalElement = document.getElementById("Modal");

if (win && loader && modalElement) {

  // ربط المودال بـ Bootstrap
  var myModal = new bootstrap.Modal(modalElement, {
      keyboard: false
  });

  win.addEventListener('click', function(){
      // إظهار دائرة التحميل
      loader.style.display = "flex"; 

      setTimeout(function(){
          // إخفاء دائرة التحميل
          loader.style.display = "none";  
          
          // إظهار النافذة المنبثقة
          myModal.show(); 
          
          // ملاحظة: الألعاب النارية ستعمل تلقائياً لأننا أضفنا سكريبت "shown.bs.modal" في ملف index.php
      }, 3000);

  });
}