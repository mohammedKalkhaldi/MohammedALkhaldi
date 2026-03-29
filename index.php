<?php
include './inc/db.php';
include './inc/form.php';
include './inc/select.php';
include './inc/db_close.php';
?>

<?php include_once './parts/header.php'; ?>



<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto ">
        <img src="imags/ramdan.jpeg" alt="">
        <h1 class="display-4 fw-normal"> مسابقة رمضان مع محمد الخالدي</h1>
        <p class="lead fw-normal">جوائز المسابقة قيمة</p>
        <p class="lead fw-normal">سيتم السحب بعد : </p>
        <h3 id="countdown"> للدخول في السحب يرجى اتباع ما يلي</h3>
  
    
<div class="container">

        <ul class="list-group list-group-flush">

<li class="list-group-item">السحب سيكون قبل رمضان في يوم الاثنين 6 رمضان </li>
<li class="list-group-item">للسعودين والمقيمين بالسعودية فقط </li>
<li class="list-group-item">يجب التاكد من كتابة البريد بالشكل الصحيح لانه وسيلة التواصل الوحيدة </li>
<li class="list-group-item"> لايمكن اختيار مبلغ مالي بدل الجائزة</li>

</ul>
    </div>
</div>





<div class="position-relative  text-center ">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
    <h3>الرجاء ادخل معلوماتك </h3>

    <div class="mb-3">
        <label for="firstName" class="form-label">الاسم الاول</label>
        <input type="text" name="firstname" class="form-control" id="fisrtName" value="<?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-text error"><?php echo $errors['firstNameError'] ?></div>
    </div>

    <div class="mb-3">
        <label for="lastName" class="form-label">الاسم الاخير </label>
        <input type="text" name="lastname" class="form-control" id="lastName" value="<?php echo htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-text error"><?php echo $errors['lastNameError'] ?></div>
    </div>

    <div class="mb-3">
        <label for="email"class="form-label">البريد الالكتروني</label>
        <input type="text" name="email" class="form-control" id="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-text error"><?php echo $errors['emailError'] ?></div>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">ارسال المعلومات</button>
</form>
 </div>
</div>


<div id="page-loader" style="display:none;">
  <div class="spinner"></div>
</div>





<div class="d-grid gpa-2 col-6 mx-auto my-5">
<button type="button" id="winner" class="btn btn-primary" >
        اختيار الرابح
    </button>
</div>

<div class="modal fade" id="Modal" tabindex="-1" aria-labelledby="Modalleabl" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
         
        <h5 class="modal-title" id="Modallabeal"> الرابح في المسابقة</h5>
        
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
     <?php foreach($users as $user): ?>
       <h1 class="display=3 modal-title" id="demoModalLabel"><?php echo htmlspecialchars($user['firstName']) . ' ' . htmlspecialchars($user['lastName']); ?></h1>
     <?php endforeach; ?>  
    </div>

     
    </div>
  </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var myModalEl = document.getElementById('Modal');
    if (myModalEl) {
        // هذا الأمر يستمع لحدث "فتح المودال"، وبمجرد أن يفتح يطلق الألعاب النارية
        myModalEl.addEventListener('shown.bs.modal', function (event) {
            confetti({
                particleCount: 200,
                spread: 90,
                origin: { y: 0.6 },
                zIndex: 1055 // لضمان ظهورها فوق المودال
            });
        });
    }
});
</script>
<?php include_once './parts/footer.php' ?>
