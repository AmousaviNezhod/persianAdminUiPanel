      </main>
    </div>
  </div>

<?php if (isset($products)) { ?>
  <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content admin-modal">
        <div class="modal-header"><h2 class="modal-title" id="productModalTitle">محصول جدید</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button></div>
        <form method="post" action="<?= $self ?>">
          <input type="hidden" name="save_product" value="1">
          <input type="hidden" name="id" id="product-id">
          <div class="modal-body">
            <div class="admin-form-grid">
              <label>نام محصول<input class="form-control" type="text" name="name" id="product-name" required></label>
              <label>برند<input class="form-control" type="text" name="brand" id="product-brand"></label>
              <label>دسته‌بندی<select class="form-select" name="category" id="product-category">
                <?php foreach ($categories as $category_item) { ?><option value="<?= htmlspecialchars($category_item['name']) ?>"><?= htmlspecialchars($category_item['name']) ?></option><?php } ?>
              </select></label>
              <label>قیمت (تومان)<input class="form-control ltr" type="number" name="price" id="product-price" min="1" required></label>
              <label>قیمت قبلی (اختیاری)<input class="form-control ltr" type="number" name="old_price" id="product-old-price" min="0"></label>
              <label>موجودی<input class="form-control ltr" type="number" name="stock" id="product-stock" min="0"></label>
              <label>برچسب<input class="form-control" type="text" name="tag" id="product-tag" placeholder="مثلاً پرفروش"></label>
              <label>رنگ<input class="form-control" type="text" name="color" id="product-color"></label>
              <label class="full">لینک تصویر<input class="form-control ltr" type="text" name="image" id="product-image" required></label>
              <label>سایزها (با ویرگول)<input class="form-control ltr" type="text" name="sizes" id="product-sizes" placeholder="40,41,42,43"></label>
              <label class="full">توضیحات<textarea class="form-control" name="description" id="product-description" rows="3" required></textarea></label>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="admin-btn ghost" data-bs-dismiss="modal">انصراف</button><button type="submit" class="admin-btn primary">ذخیره محصول</button></div>
        </form>
      </div>
    </div>
  </div>
<?php } ?>

<?php if (isset($users)) { ?>
  <div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content admin-modal">
        <div class="modal-header"><h2 class="modal-title" id="userModalTitle">کاربر جدید</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button></div>
        <form method="post" action="<?= $self ?>">
          <input type="hidden" name="save_user" value="1">
          <input type="hidden" name="id" id="user-id">
          <div class="modal-body">
            <div class="admin-form-grid">
              <label>نام و نام خانوادگی<input class="form-control" type="text" name="name" id="user-name" required></label>
              <label>نام کاربری<input class="form-control ltr" type="text" name="username" id="user-username" required></label>
              <label>شماره تلفن<input class="form-control ltr" type="tel" name="phone" id="user-phone" placeholder="09121234567" required></label>
              <label>رمز عبور<input class="form-control ltr" type="password" name="password" id="user-password" autocomplete="new-password"></label>
              <label class="full">لینک عکس پروفایل<input class="form-control ltr" type="text" name="image" id="user-image"></label>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="admin-btn ghost" data-bs-dismiss="modal">انصراف</button><button type="submit" class="admin-btn primary">ذخیره کاربر</button></div>
        </form>
      </div>
    </div>
  </div>
<?php } ?>

  <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content admin-modal">
        <div class="modal-header"><h2 class="modal-title">تأیید حذف</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button></div>
        <form method="post" action="<?= $self ?>">
          <input type="hidden" name="delete_type" id="delete-type">
          <input type="hidden" name="delete_id" id="delete-id">
          <div class="modal-body"><p class="admin-delete-text">آیا از حذف <strong id="delete-name"></strong> مطمئن هستید؟ این کار قابل برگشت نیست.</p></div>
          <div class="modal-footer"><button type="button" class="admin-btn ghost" data-bs-dismiss="modal">انصراف</button><button type="submit" class="admin-btn danger">حذف</button></div>
        </form>
      </div>
    </div>
  </div>

  <script src="vendor/bootstrap.bundle.min.js"></script>
  <script>
    const adminProducts = <?= isset($products) ? json_encode(array_values($products), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '[]' ?>;
    const adminUsers = <?= isset($users) ? json_encode(array_values($users), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '[]' ?>;
    const productModal = document.getElementById('productModal') ? new bootstrap.Modal(document.getElementById('productModal')) : null;
    const userModal = document.getElementById('userModal') ? new bootstrap.Modal(document.getElementById('userModal')) : null;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    function openProduct() {
      if (!productModal) return;
      document.getElementById('product-id').value = '';
      document.getElementById('productModalTitle').textContent = 'محصول جدید';
      document.getElementById('product-name').value = '';
      document.getElementById('product-brand').value = '';
      document.getElementById('product-category').selectedIndex = 0;
      document.getElementById('product-price').value = '';
      document.getElementById('product-old-price').value = '';
      document.getElementById('product-stock').value = '10';
      document.getElementById('product-tag').value = 'موجود';
      document.getElementById('product-color').value = 'مشکی';
      document.getElementById('product-image').value = '';
      document.getElementById('product-sizes').value = '40,41,42,43';
      document.getElementById('product-description').value = '';
      productModal.show();
    }

    function editProduct(id) {
      if (!productModal) return;
      const product = adminProducts.find(function (item) { return Number(item.id) === Number(id); });
      if (!product) return;
      document.getElementById('product-id').value = product.id;
      document.getElementById('productModalTitle').textContent = 'ویرایش محصول';
      document.getElementById('product-name').value = product.name;
      document.getElementById('product-brand').value = product.brand;
      document.getElementById('product-category').value = product.category;
      document.getElementById('product-price').value = product.price;
      document.getElementById('product-old-price').value = product.old_price || '';
      document.getElementById('product-stock').value = product.stock;
      document.getElementById('product-tag').value = product.tag || '';
      document.getElementById('product-color').value = product.color || '';
      document.getElementById('product-image').value = product.image;
      document.getElementById('product-sizes').value = product.sizes || '';
      document.getElementById('product-description').value = product.description;
      productModal.show();
    }

    function openUser() {
      if (!userModal) return;
      document.getElementById('user-id').value = '';
      document.getElementById('userModalTitle').textContent = 'کاربر جدید';
      document.getElementById('user-name').value = '';
      document.getElementById('user-username').value = '';
      document.getElementById('user-phone').value = '';
      document.getElementById('user-password').value = '';
      document.getElementById('user-password').required = true;
      document.getElementById('user-image').value = '';
      userModal.show();
    }

    function editUser(id) {
      if (!userModal) return;
      const user = adminUsers.find(function (item) { return Number(item.id) === Number(id); });
      if (!user) return;
      document.getElementById('user-id').value = user.id;
      document.getElementById('userModalTitle').textContent = 'ویرایش کاربر';
      document.getElementById('user-name').value = user.name;
      document.getElementById('user-username').value = user.username;
      document.getElementById('user-phone').value = user.phone;
      document.getElementById('user-password').value = '';
      document.getElementById('user-password').required = false;
      document.getElementById('user-image').value = user.image;
      userModal.show();
    }

    document.querySelectorAll('[data-new-product]').forEach(function (button) { button.addEventListener('click', openProduct); });
    document.querySelectorAll('[data-edit-product]').forEach(function (button) { button.addEventListener('click', function () { editProduct(button.dataset.editProduct); }); });
    document.querySelectorAll('[data-new-user]').forEach(function (button) { button.addEventListener('click', openUser); });
    document.querySelectorAll('[data-edit-user]').forEach(function (button) { button.addEventListener('click', function () { editUser(button.dataset.editUser); }); });
    document.querySelectorAll('[data-delete-type]').forEach(function (button) {
      button.addEventListener('click', function () {
        document.getElementById('delete-type').value = button.dataset.deleteType;
        document.getElementById('delete-id').value = button.dataset.deleteId;
        document.getElementById('delete-name').textContent = button.dataset.deleteName;
        deleteModal.show();
      });
    });
  </script>
</body>
</html>
