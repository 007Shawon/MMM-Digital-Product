<?php $__env->startSection('title', 'Customer Checkout'); ?>

<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/select2.min.css')); ?>"/>
    <style>
        .checkout-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #fff;
            margin-bottom: 20px;
        }

        .checkout-card h5 {
            margin-bottom: 15px;
            font-weight: bold;
        }

        .checkout-products {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            background: #fafafa;
            margin-bottom: 20px;
        }

        .checkout-products ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .checkout-products li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed #ddd;
        }

        .checkout-products li:last-child {
            border-bottom: none;
        }

        .checkout-products .product-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkout-products img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }

        .checkout-products .quantity {
            font-weight: bold;
            margin-left: 5px;
        }

        .checkout-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.1rem;
            padding: 10px 0;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            margin-top: 10px;
        }

        .order_place {
            width: 100%;
            padding: 12px;
            font-size: 1.1rem;
            background-color: #28a745;
            border: none;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }

        .order_place:hover {
            background-color: #218838;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <section class="checkout-section">
        <?php
            $subtotal = 0;
            $cartItems = Cart::instance('shopping')->content();
            foreach($cartItems as $item) {
                $subtotal += $item->price * $item->qty;
            }
        ?>

        <div class="container">
            <div class="row">
                <!-- Left Column: Order Info -->
                <div class="col-md-6">
                    <div class="checkout-card">
                        <h5>আপনার তথ্য</h5>
                        <form action="<?php echo e(route('customer.ordersave')); ?>" method="POST" data-parsley-validate="">
                            <?php echo csrf_field(); ?>
                            <!-- Name -->
                            <div class="form-group mb-3">
                                <label for="name">আপনার নাম *</label>
                                <input type="text" id="name"
                                       class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="name"
                                       value="<?php if(Auth::guard('customer')->user()): ?><?php echo e(Auth::guard('customer')->user()->name); ?><?php else: ?><?php echo e(old('name')); ?> <?php endif; ?>"
                                       required />
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="invalid-feedback" role="alert"><strong><?php echo e($message); ?></strong></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Phone -->
                            <div class="form-group mb-3">
                                <label for="phone">মোবাইল নাম্বার *</label>
                                <input type="text" minlength="11" maxlength="11" pattern="0[0-9]+"
                                       title="Please enter an 11-digit number." id="phone"
                                       class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="phone"
                                       value="<?php if(Auth::guard('customer')->user()): ?><?php echo e(Auth::guard('customer')->user()->phone); ?><?php else: ?><?php echo e(old('phone')); ?><?php endif; ?>"
                                       required />
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="invalid-feedback" role="alert"><strong><?php echo e($message); ?></strong></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Email -->
                            <div class="form-group mb-3">
                                <label for="email">ইমেইল *</label>
                                <input type="email" id="email"
                                       class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="email"
                                       value="<?php if(Auth::guard('customer')->user()): ?><?php echo e(Auth::guard('customer')->user()->email); ?><?php else: ?><?php echo e(old('email')); ?> <?php endif; ?>"
                                       required />
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="invalid-feedback" role="alert"><strong><?php echo e($message); ?></strong></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Address -->
                            <div class="form-group mb-3">
                                <label for="address">ঠিকানা *</label>
                                <input type="address" id="address"
                                       class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="address"
                                       value="<?php if(Auth::guard('customer')->user()): ?><?php echo e(Auth::guard('customer')->user()->address); ?><?php else: ?><?php echo e(old('address')); ?> <?php endif; ?>"
                                       required />
                                <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="invalid-feedback" role="alert"><strong><?php echo e($message); ?></strong></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="order_place">অর্ডার করুন</button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Selected Products + Total -->
                <div class="col-md-6">
                    <div class="checkout-products">
                        <h5>নির্বাচিত প্রোডাক্টসমূহ</h5>
                        <ul>
                            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <div class="product-info">
                                        <img src="<?php echo e(asset($item->options->image)); ?>" alt="<?php echo e($item->name); ?>">
                                        <div>
                                            <div><?php echo e($item->name); ?>

                                                <?php if($item->options->product_size): ?>
                                                    (Size: <?php echo e($item->options->product_size); ?>)
                                                <?php endif; ?>
                                                <?php if($item->options->product_color): ?>
                                                    (Color: <?php echo e($item->options->product_color); ?>)
                                                <?php endif; ?>
                                            </div>
                                            <div>Quantity: <span class="quantity"><?php echo e($item->qty); ?></span></div>
                                        </div>
                                    </div>
                                    <span>৳ <?php echo e($item->price * $item->qty); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                        <!-- Dynamic Total -->
                        <div class="checkout-total">
                            <span>মোট</span>
                            <span id="net_total">৳ <?php echo e($subtotal); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script src="<?php echo e(asset('public/frontEnd/js/parsley.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/form-validation.init.js')); ?>"></script>
    <script src="<?php echo e(asset('public/frontEnd/js/select2.min.js')); ?>"></script>
    <script>
        $(document).ready(function () {
            $(".select2").select2();
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\mmm-digital\resources\views/frontEnd/layouts/customer/checkout.blade.php ENDPATH**/ ?>