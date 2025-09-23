@extends('layout')

@section('content')
<div class="products-container">
    <div class="products-header mb-4">
        <h2 class="text-center" style="background: linear-gradient(135deg, #667eea 0%, #c4611a 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
            Produk Kami
        </h2>
        <p class="text-center text-muted">Temukan Penawaran Terbaik</p>
    </div>

    <div class="row mt-4">
        @foreach($products as $product)
            <div class="col-md-3 mb-4">
                <div class="product-card" style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s ease; animation: fadeInUp 0.6s ease-out;">
                    <div class="product-image-container" style="position: relative; overflow: hidden;">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="card-img-top product-image"
                             style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">

                        <!-- Overlay on hover -->
                        <div class="product-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(102, 126, 234, 0.9); display: flex; justify-content: center; align-items: center; opacity: 0; transition: opacity 0.3s ease;">
                            <button class="btn btn-light quick-view-btn" style="border-radius: 25px; padding: 8px 16px; transform: translateY(20px); transition: transform 0.3s ease;">
                                <i class="fa fa-eye"></i> Quick View
                            </button>
                        </div>

                        <!-- Stock badge -->
                        <div class="stock-badge" style="position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem;">
                            Stok Tersedia
                        </div>
                    </div>

                    <div class="card-body product-info" style="padding: 20px;">
                        <h5 class="card-title fw-bold mb-2" style="color: #333;">{{ $product->name }}</h5>
                        <p class="card-text text-muted mb-3" style="font-size: 0.9rem; line-height: 1.4;">{{ Str::limit($product->description, 80) }}</p>

                        <div class="product-price mb-3">
                            <span class="h5 fw-bold" style="color: #667eea;">Rp{{ $product->price }}</span>
                        </div>

                        <div class="product-actions">
                            <button class="btn btn-warning btn-block add-to-cart-btn" data-product-id="{{ $product->id }}"
                                    style="border-radius: 25px; padding: 12px; background: linear-gradient(135deg, #c4611a 0%, #fdd214 100%); border: none; transition: all 0.3s ease; width: 100%;">
                                <i class="fa fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .product-card {
        border: none;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }

    .product-image {
        border-radius: 15px 15px 0 0;
    }

    .product-image:hover {
        transform: scale(1.1);
    }

    .product-card:hover .product-overlay {
        opacity: 1;
    }

    .product-card:hover .quick-view-btn {
        transform: translateY(0);
    }

    .add-to-cart-btn {
        position: relative;
        overflow: hidden;
    }

    .add-to-cart-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
    }

    .add-to-cart-btn:active {
        transform: translateY(0);
    }

    .stock-badge {
        animation: pulse 2s infinite;
    }

    .product-info {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-actions {
        margin-top: auto;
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

    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
        }
    }

    /* Loading spinner for add to cart */
    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #ffc107;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Notification styles */
    .product-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
</style>
@endsection

@section('scripts')
<script type="text/javascript">

    // Enhanced add to cart functionality
    $('.add-to-cart-btn').click(function(e) {
        e.preventDefault();

        var btn = $(this);
        var productId = btn.data('product-id');
        var originalText = btn.html();

        // Add loading state
        btn.prop('disabled', true);
        btn.html('<div class="loading-spinner" style="color: white; margin-right: 10px;"></div> Adding to cart...');

        $.ajax({
            url: '/add-to-cart/' + productId,
            method: "GET",
            success: function(response) {
                // Show success notification
                showProductNotification('Product added to cart successfully!', 'success');

                // Update cart count in header
                updateCartCount();

                // Reset button after delay
                setTimeout(function() {
                    btn.prop('disabled', false);
                    btn.html('<i class="fa fa-check"></i> Added!');
                    setTimeout(function() {
                        btn.html(originalText);
                    }, 1500);
                }, 1000);
            },
            error: function() {
                // Show error notification
                showProductNotification('Error adding product to cart. Please try again.', 'error');

                // Reset button
                btn.prop('disabled', false);
                btn.html(originalText);
            }
        });
    });

    // Quick view functionality
    $('.quick-view-btn').click(function(e) {
        e.preventDefault();
        e.stopPropagation();

        var productCard = $(this).closest('.product-card');
        var productName = productCard.find('.card-title').text();
        var productPrice = productCard.find('.product-price .h5').text();
        var productImage = productCard.find('.product-image').attr('src');

        // Simple quick view modal
        var modal = $('<div class="modal fade" style="z-index: 99999;">' +
            '<div class="modal-dialog modal-lg">' +
                '<div class="modal-content" style="border-radius: 15px;">' +
                    '<div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #c4611a 100%); color: white; border: none; border-radius: 15px 15px 0 0;">' +
                        '<h5 class="modal-title"><i class="fa fa-eye"></i> Quick View</h5>' +
                        '<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>' +
                    '</div>' +
                    '<div class="modal-body">' +
                        '<div class="row">' +
                            '<div class="col-md-6">' +
                                '<img src="' + productImage + '" class="img-fluid" style="border-radius: 10px;">' +
                            '</div>' +
                            '<div class="col-md-6">' +
                                '<h3>' + productName + '</h3>' +
                                '<h4 style="color: #667eea;">' + productPrice + '</h4>' +
                                '<p class="text-muted">This is a quick preview of the product. Click "Add to Cart" to purchase or close this modal to continue browsing.</p>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                    '<div class="modal-footer" style="border: none;">' +
                        '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 25px;">Close</button>' +
                        '<button type="button" class="btn btn-warning add-to-cart-modal" style="border-radius: 25px; background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); border: none;">Add to Cart</button>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>');

        $('body').append(modal);
        modal.modal('show');

        modal.on('hidden.bs.modal', function() {
            modal.remove();
        });

        // Add to cart from modal
        modal.find('.add-to-cart-modal').click(function() {
            var addBtn = productCard.find('.add-to-cart-btn');
            addBtn.click();
            modal.modal('hide');
        });
    });

    // Update cart count function
    function updateCartCount() {
        $.ajax({
            url: '/cart',
            method: "GET",
            success: function(response) {
                // This would need to be implemented to get actual cart count
                // For now, we'll just update the badge with a simple animation
                var currentCount = parseInt($('.cart-badge').text()) || 0;
                $('.cart-badge').text(currentCount + 1);
                $('.cart-badge').addClass('animate__animated animate__bounce');
                setTimeout(function() {
                    $('.cart-badge').removeClass('animate__animated animate__bounce');
                }, 1000);
            }
        });
    }

    // Product notification function
    function showProductNotification(message, type) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';

        var notification = $('<div class="alert ' + alertClass + ' alert-dismissible fade show product-notification animate__animated animate__fadeInRight">')
            .html('<i class="fa ' + icon + '"></i> ' + message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>');

        $('body').append(notification);

        setTimeout(function() {
            notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }

    // Add stagger animation to product cards
    $(document).ready(function() {
        $('.product-card').each(function(index) {
            var card = $(this);
            setTimeout(function() {
                card.addClass('animate__animated animate__fadeInUp');
            }, index * 100);
        });
    });

</script>
@endsection
