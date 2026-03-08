<header id="sticky-menu" class="header">
    <?php
            use App\Models\Models\Category;
            $cat_parent = Category::where('c_parent', 0)->get();
            ?>
    <div class="header-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4 col-7">
                    <div class="logo text-start" style="margin-left: 70px;">
                        <a href="<?php echo e(route('home')); ?>" style="text-decoration: none;">
                            <img src=" img/logo/logo.png " alt=""  style="height:100px" />
                            <h3 style="color: #f09439; margin: 10px 0 6px; font-weight: 700; font-family: 'Arial', sans-serif; line-height: 1.2; text-align: center;">Siêu Thị Điện Tử</h3>
                            <p style="color: #666; font-size: 14px; margin: 0; line-height: 1.35; text-align: center;">Mua sắm thông minh - Giá tốt mỗi ngày</p>
                        </a>
                    </div>
                </div>
                <div class="col-md-8 col-5">
                    <div class="input-group" style="top:43px; justify-content: flex-end; margin-right: 120px; display: flex; align-items: center; gap: 15px;">
                        <form action="<?php echo e(route('get.product.list')); ?>" method="GET" id="searchform" style="display: flex; align-items: center; position: relative;">
                            <i class="zmdi zmdi-search" style="position: absolute; left: 10px; font-size: 20px; color: #999; z-index: 10;"></i>
                            <input type="text" class="form-control" name="k" id="searchKeywordInput" placeholder="Tìm kiếm" autocomplete="off" style="flex: 1; margin-bottom: 0; max-width: 300px; padding-left: 40px;">
                            <div id="searchSuggestionBox" style="display:none; position:absolute; top: calc(100% + 8px); left: 0; width: 100%; max-width: 300px; background:#fff; border:1px solid #e7e7e7; border-radius: 10px; box-shadow: 0 12px 28px rgba(0,0,0,.14); z-index:9999; overflow:hidden;"></div>
                        </form>
                        <a class="cart-icon" href="<?php echo e(route('cart.index')); ?>" style="text-decoration: none; color: inherit;">
                            <i class="zmdi zmdi-shopping-cart" style="font-size: 35px;"></i>
                            <span><?php echo e($carts->sum('quantity')); ?></span>
                        </a>
                    </div>
                    <div class="mini-cart text-end" style="margin-right: 50px; display: none;">
                        <ul>
                            <li>
                                <a class="cart-icon" href="<?php echo e(route('cart.index')); ?>">
                                    <i class="zmdi zmdi-shopping-cart"></i>
                                    <span><?php echo e($carts->sum('quantity')); ?></span>
                                </a>
                            </li>
                           
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- MAIN-MENU START -->
    <div class="menu-toggle hamburger hamburger--emphatic d-none d-md-block">
        <div class="hamburger-box">
            <div class="hamburger-inner"></div>
        </div>
    </div>
    <div class="main-menu  d-none d-md-block">
        <nav>
            <ul>
                <li><a href="<?php echo e(route('home')); ?>">Trang chủ</a></li>
                <li><a href="#">Sản phẩm</a>
                    <div class="mega-menu menu-scroll">
                        <div class="table">
                            <div class="table-cell">
                                <div class="half-width">
                                    <ul class="level1">
                                        <?php $__currentLoopData = $cat_parent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="level1 first parent"><a class="active" href="<?php echo e(route('get.list.product',[$category->c_slug,$category->id])); ?>"><?php echo e($category->c_name); ?></a>
                                            <ul class="level2" >
                                                <?php
                                                $cat_children = Category::where('c_parent',$category->id )->get();
                                                ?>
                                                <?php $__currentLoopData = $cat_children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="level2 nav-2-1-1 first"> <a href="<?php echo e(route('get.list.product',[$category->c_slug,$category->id])); ?>"><?php echo e($category->c_name); ?></a> <span></span></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                             </div>
                        </div>
                    </div>
                </li>
                <li><a href="<?php echo e(route('get.list.article')); ?>">Tin tức</a></li>
                <li><a href="">Giới thiệu</a></li>
                <li><a href="<?php echo e(route('contact.index')); ?>">Liên hệ</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
    (function () {
        var input = document.getElementById('searchKeywordInput');
        var box = document.getElementById('searchSuggestionBox');
        if (!input || !box) return;

        var debounceTimer;

        function hideBox() {
            box.style.display = 'none';
            box.innerHTML = '';
        }

        function renderSuggestions(items) {
            if (!items.length) {
                box.innerHTML = '<div style="padding:10px 12px; color:#777; font-size:13px;">Không tìm thấy sản phẩm gợi ý</div>';
                box.style.display = 'block';
                return;
            }

            var html = items.map(function (item) {
                var image = item.image || '';
                return '<a href="' + item.url + '" style="display:flex; gap:10px; align-items:center; padding:10px 12px; text-decoration:none; border-bottom:1px solid #f2f2f2;">'
                    + '<img src="' + image + '" alt="' + item.name + '" style="width:40px; height:40px; object-fit:cover; border-radius:6px; background:#fafafa;">'
                    + '<span style="flex:1; min-width:0;">'
                    + '<span style="display:block; color:#222; font-size:13px; line-height:1.3; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">' + item.name + '</span>'
                    + '<span style="display:block; color:#f09439; font-size:12px; margin-top:2px;">' + item.price + ' VND</span>'
                    + '</span>'
                    + '</a>';
            }).join('');

            box.innerHTML = html;
            box.style.display = 'block';
        }

        function fetchSuggestions(keyword) {
            var url = '<?php echo e(route('product.suggest')); ?>?k=' + encodeURIComponent(keyword);

            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(function (response) {
                    return response.ok ? response.json() : [];
                })
                .then(function (data) {
                    renderSuggestions(Array.isArray(data) ? data : []);
                })
                .catch(function () {
                    hideBox();
                });
        }

        input.addEventListener('input', function () {
            var keyword = input.value.trim();
            clearTimeout(debounceTimer);

            if (keyword.length < 2) {
                hideBox();
                return;
            }

            debounceTimer = setTimeout(function () {
                fetchSuggestions(keyword);
            }, 300);
        });

        document.addEventListener('click', function (event) {
            if (!box.contains(event.target) && event.target !== input) {
                hideBox();
            }
        });

        input.addEventListener('focus', function () {
            if (input.value.trim().length >= 2 && box.innerHTML.trim() !== '') {
                box.style.display = 'block';
            }
        });
    })();
</script>
<?php /**PATH C:\webbanhang\resources\views/components/header.blade.php ENDPATH**/ ?>