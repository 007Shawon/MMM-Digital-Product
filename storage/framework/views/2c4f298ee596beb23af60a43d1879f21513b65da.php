<?php $__env->startSection('title','Order Success'); ?>
<?php $__env->startSection('content'); ?>

    <section class="customer-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-8">
                    <div class="success-img">
                        <img src="<?php echo e(asset('public/frontEnd/images/order-success.png')); ?>" alt="">
                    </div>
                    <div class="success-title">
                        <h2>আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে। আমাদের প্রতিনিধি শীঘ্রই আপনার সাথে যোগাযোগ করবেন।</h2>
                    </div>

                    <?php
                        $orderAmount = floatval($order->amount);
                        $orderDiscount = floatval($order->discount ?? 0);
                        $orderShipping = floatval($order->shipping_charge ?? 0);
                        $payments = $order->payment ?? null;
                    ?>

                    <h5 class="my-3">Your Order Details</h5>
                    <table class="table table-bordered">
                        <tbody>
                        <tr>
                            <td>Invoice ID: <strong><?php echo e($order->invoice_id); ?></strong></td>
                            <td>Date: <strong><?php echo e($order->created_at->format('d-m-Y')); ?></strong></td>
                            <td>Phone: <strong><?php echo e($order->customer?->phone ?? 'N/A'); ?></strong></td>
                            <td>Email: <strong><?php echo e($order->customer?->email ?? 'N/A'); ?></strong></td>
                        </tr>
                        
                        </tbody>
                    </table>

                    <h5 class="my-4">Billing Details</h5>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Product</th>
                            <th>Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $__currentLoopData = $order->orderdetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($item->product_name); ?> x <?php echo e($item->qty); ?>

                                    <?php if($item->product_size): ?> (Size: <?php echo e($item->product_size); ?>) <?php endif; ?>
                                    <?php if($item->product_color): ?> (Color: <?php echo e($item->product_color); ?>) <?php endif; ?>
                                </td>
                                <td>৳<?php echo e(number_format(floatval($item->sale_price) * $item->qty, 2)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <tr>
                            <th class="text-end">Grand Total</th>
                            <td>৳<?php echo e(number_format($orderAmount, 2)); ?></td>
                        </tr>
                        </tbody>
                    </table>

                    <h5 class="my-4">Billing Address</h5>
                    <p><?php echo e($order->customer?->name ?? ''); ?></p>
                    <p><?php echo e($order->customer?->phone ?? ''); ?></p>
                    <p><?php echo e($order->customer?->address ?? ''); ?></p>

                    <a href="<?php echo e(route('home')); ?>" class="btn btn-primary my-3">Go To Home</a>
                    <button onclick="showTotalAndDownload()" class="btn btn-success">Save PDF</button>
                </div>
            </div>
        </div>
    </section>

    <section id="customer-invoice" style="display:none;">
        <div class="container">
            <div class="invoice-innter" style="width:760px;margin:0 auto;background:#fff;padding:30px;">
                <table style="width:100%">
                    <tr>
                        <td style="width:40%">
                            <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" width="190" alt="">
                            <p><strong>Payment Method:</strong> <?php echo e($payments?->payment_method ?? 'N/A'); ?></p>
                            <p><strong>Invoice From:</strong> <?php echo e($generalsetting->name); ?></p>
                            <p><?php echo e($contact->phone); ?></p>
                            <p><?php echo e($contact->email); ?></p>
                            <p><?php echo e($contact->address); ?></p>
                        </td>
                        <td style="width:60%">
                            <p style="text-align:right;">Invoice ID: #<?php echo e($order->invoice_id); ?></p>
                            <p style="text-align:right;">Date: <?php echo e($order->created_at->format('d-m-Y')); ?></p>
                            <p style="text-align:right;"><strong>Invoice To:</strong></p>
                            <p style="text-align:right;"><?php echo e($order->shipping?->name ?? ''); ?></p>
                            <p style="text-align:right;"><?php echo e($order->shipping?->phone ?? ''); ?></p>
                            <p style="text-align:right;"><?php echo e($order->shipping?->address ?? ''); ?></p>
                            <p style="text-align:right;"><?php echo e($order->shipping?->area ?? ''); ?></p>
                        </td>
                    </tr>
                </table>

                <table class="table" style="margin-top:30px;">
                    <thead style="background:#4DBC60;color:#fff;">
                    <tr>
                        <th>SL</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $__currentLoopData = $order->orderdetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($value->product_name); ?></td>
                            <td>৳<?php echo e(number_format($value->sale_price,2)); ?></td>
                            <td><?php echo e($value->qty); ?></td>
                            <td>৳<?php echo e(number_format($value->sale_price*$value->qty,2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script>
        function showTotalAndDownload() {
            document.getElementById('customer-invoice').style.display = 'block';
            var element = document.querySelector('.invoice-innter');
            html2pdf().from(element).set({ margin:1, filename:'invoice.pdf', html2canvas:{scale:2}, jsPDF:{orientation:'portrait',unit:'mm',format:'a4'} }).save();
            setTimeout(()=>{ document.getElementById('customer-invoice').style.display='none'; }, 100);
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\mmm-digital\resources\views/frontEnd/layouts/customer/order_success.blade.php ENDPATH**/ ?>