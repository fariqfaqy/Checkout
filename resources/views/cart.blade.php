@extends('layout')
@section('content')
<div class="cart-container" style="animation: fadeInUp 0.6s ease-out;">
    @if(session('cart'))
        <div class="cart-header mb-4">
            <h2 class="text-center" style="background: linear-gradient(135deg, #c4611a 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Keranjang Saya
            </h2>
        </div>

        <div class="table-responsive">
            <table id="cart" class="table table-hover" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                <thead style="background: linear-gradient(135deg, #c4611a 0%, #764ba2 100%); color: white;">
                    <tr>
                        <th style="width:50%; border: none; padding: 20px;">Barang</th>
                        <th style="width:10%; border: none; padding: 20px;">Harga</th>
                        <th style="width:8%; border: none; padding: 20px;">Jumlah</th>
                        <th style="width:22%; border: none; padding: 20px;" class="text-center">Subtotal</th>
                        <th style="width:10%; border: none; padding: 20px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0 @endphp
                    @foreach(session('cart') as $id => $details)
                        @php $total += $details['price'] * $details['quantity'] @endphp
                        <tr data-id="{{ $id }}" class="cart-item-row" style="transition: all 0.3s ease;">
                            <td data-th="Product" style="padding: 20px;">
                                <div class="row align-items-center">
                                    <div class="col-sm-3">
                                        <img src="{{ $details['image'] }}" class="img-fluid cart-product-image" style="border-radius: 10px; transition: transform 0.3s ease;" />
                                    </div>
                                    <div class="col-sm-9">
                                        <h5 class="mb-2 fw-bold">{{ $details['name'] }}</h5>
                                        <div class="product-info">
                                            <span class="badge" style="background: linear-gradient(135deg, #c4611a 0%, #764ba2 100%);">In Stock</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td data-th="Price" style="padding: 20px; font-weight: bold; color: #c4611a;">
                                Rp{{ $details['price'] }}
                            </td>
                            <td data-th="Quantity" style="padding: 20px;">
                                <div class="quantity-wrapper">
                                    <input type="number" value="{{ $details['quantity'] }}" class="form-control quantity update-cart"
                                           min="1" style="border-radius: 25px; border: 2px solid #e9ecef; transition: all 0.3s ease; text-align: center;" />
                                    <div class="quantity-controls mt-2">
                                        <button class="btn btn-sm btn-outline-secondary decrease-qty" style="border-radius: 50%; width: 30px; height: 30px; padding: 0;">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary increase-qty ms-2" style="border-radius: 50%; width: 30px; height: 30px; padding: 0;">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td data-th="Subtotal" class="text-center" style="padding: 20px; font-weight: bold; color: #c4611a;">
                                <span class="subtotal">Rp{{ $details['price'] * $details['quantity'] }}</span>
                            </td>
                            <td class="actions text-center" data-th="" style="padding: 20px;">
                                <button class="btn btn-danger btn-sm remove-from-cart" style="border-radius: 25px; padding: 8px 16px; transition: all 0.3s ease;">
                                    <i class="fa fa-trash-o"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                        <td colspan="5" class="text-end" style="padding: 30px;">
                            <div class="cart-total-section">
                                <h3 class="mb-3">
                                    <strong>Total: <span style="color: #c4611a;">Rp{{ $total }}</span></strong>
                                </h3>
                                <div class="cart-actions">
                                    <a href="{{ url('/') }}" class="btn btn-outline-warning me-3" style="border-radius: 25px; padding: 12px 24px; transition: all 0.3s ease;">
                                        <i class="fa fa-angle-left"></i> Lanjut Belanja
                                    </a>
                                    <button class="btn btn-success checkout-btn" style="border-radius: 25px; padding: 12px 24px; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none; transition: all 0.3s ease;">
                                        <i class="fa fa-credit-card"></i> Bayar
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @else
        <div class="empty-cart-state text-center" style="padding: 60px 20px;">
            <div style="font-size: 4rem; opacity: 0.3; margin-bottom: 20px;"></div>
            <h3 class="mb-3">Keranjang kosong !</h3>
            <p class="text-muted mb-4">Anda belum memilih Produk Apapun.</p>
            <a href="{{ url('/') }}" class="btn btn-primary" style="border-radius: 25px; padding: 12px 24px; background: linear-gradient(135deg, #c4611a 0%, #764ba2 100%); border: none;">
                <i class="fa fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    @endif
</div>

<style>
    .cart-product-image:hover {
        transform: scale(1.05);
    }

    .quantity-wrapper {
        position: relative;
    }

    .quantity-controls {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .cart-item-row:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .checkout-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
    }

    .subtotal {
        transition: all 0.3s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 15px;
    }
</style>
@endsection

@section('scripts')
<script type="text/javascript">

    // Enhanced cart update with animations
    $(".update-cart").change(function (e) {
        e.preventDefault();

        var ele = $(this);
        var row = ele.closest('tr');
        var subtotalElement = row.find('.subtotal');

        // Add loading state
        ele.prop('disabled', true);
        ele.after('<div class="loading-spinner ms-2" style="display: inline-block;"></div>');

        $.ajax({
            url: '{{ route('update.cart') }}',
            method: "patch",
            data: {
                _token: '{{ csrf_token() }}',
                id: ele.closest("tr").attr("data-id"),
                quantity: ele.val()
            },
            success: function (response) {
                // Animate subtotal change
                subtotalElement.fadeOut(200, function() {
                    $(this).text('$' + (ele.val() * {{ $details['price'] ?? 0 }})).fadeIn(200);
                });

                // Update total in header
                updateCartTotal();

                // Show success feedback
                showNotification('Cart updated successfully!', 'success');

                // Remove loading state
                ele.prop('disabled', false);
                ele.siblings('.loading-spinner').remove();
            },
            error: function() {
                showNotification('Error updating cart. Please try again.', 'error');
                ele.prop('disabled', false);
                ele.siblings('.loading-spinner').remove();
            }
        });
    });

    // Enhanced remove functionality
    $(".remove-from-cart").click(function (e) {
        e.preventDefault();

        var ele = $(this);
        var row = ele.closest('tr');

        if(confirm("Are you sure you want to remove this item from your cart?")) {
            // Add loading state
            ele.prop('disabled', true);
            ele.html('<div class="loading-spinner" style="color: white;"></div> Removing...');

            $.ajax({
                url: '{{ route('remove.from.cart') }}',
                method: "DELETE",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: ele.closest("tr").attr("data-id")
                },
                success: function (response) {
                    // Animate row removal
                    row.fadeOut(300, function() {
                        $(this).remove();
                        updateCartTotal();

                        // Check if cart is empty
                        if($('.cart-item-row').length === 0) {
                            location.reload();
                        }
                    });

                    showNotification('Item removed from cart successfully!', 'success');
                },
                error: function() {
                    showNotification('Error removing item. Please try again.', 'error');
                    ele.prop('disabled', false);
                    ele.html('<i class="fa fa-trash-o"></i> Remove');
                }
            });
        }
    });

    // Quantity control buttons
    $('.decrease-qty').click(function() {
        var input = $(this).closest('.quantity-wrapper').find('input');
        var currentVal = parseInt(input.val());
        if(currentVal > 1) {
            input.val(currentVal - 1).trigger('change');
        }
    });

    $('.increase-qty').click(function() {
        var input = $(this).closest('.quantity-wrapper').find('input');
        var currentVal = parseInt(input.val());
        input.val(currentVal + 1).trigger('change');
    });

    // Update cart total function
    function updateCartTotal() {
        var total = 0;
        $('.cart-item-row').each(function() {
            var price = parseFloat($(this).find('.quantity').val()) *
                       parseFloat($(this).find('[data-th="Price"]').text().replace('$', ''));
            total += price;
        });

        // Animate total update
        $('.cart-total-section h3 strong span').fadeOut(200, function() {
            $(this).text('$' + total.toFixed(2)).fadeIn(200);
        });
    }

    // Notification function
    function showNotification(message, type) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';

        var notification = $('<div class="alert ' + alertClass + ' alert-dismissible fade show notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">')
            .html('<i class="fa ' + icon + '"></i> ' + message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>');

        $('body').append(notification);

        setTimeout(function() {
            notification.fadeOut(00, function() {
                $(this).remove();
            });
        }, 3000);
    }

    // Checkout button animation
    $('.checkout-btn').click(function() {
        $(this).html('<div class="loading-spinner" style="color: white; margin-right: 10px;"></div> Processing...');
        $(this).prop('disabled', true);

        // Simulate checkout process
        setTimeout(function() {
            alert('Checkout functionality would be implemented here!\n\nTotal: $' + $('.cart-total-section h3 strong span').text());
        }, 2000);
    });

</script>
@endsection
