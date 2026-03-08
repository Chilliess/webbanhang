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
                            <input type="text" class="form-control" name="k" placeholder="Tìm kiếm" style="flex: 1; margin-bottom: 0; max-width: 300px; padding-left: 40px;">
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
<?php /**PATH C:\webbanhang\webbanhang\resources\views/components/header.blade.php ENDPATH**/ ?>