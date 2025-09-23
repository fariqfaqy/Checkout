// Enhanced Cart Interactions
$(document).ready(function() {

    // Add to cart functionality with enhanced animations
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
                showNotification('Product added to cart successfully!', 'success');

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
                showNotification('Error adding product to cart. Please try again.', 'error');

                // Reset button
                btn.prop('disabled', false);
                btn.html(originalText);
            }
        });
    });

    // Update cart functionality
    $(".update-cart").change(function (e) {
        e.preventDefault();

        var ele = $(this);
        var row = ele.closest('tr');
        var subtotalElement = row.find('.subtotal');

        // Add loading state
        ele.prop('disabled', true);
        ele.after('<div class="loading-spinner ms-2" style="display: inline-block;"></div>');

        $.ajax({
            url: '/update-cart',
            method: "PATCH",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                id: ele.closest("tr").attr("data-id"),
                quantity: ele.val()
            },
            success: function (response) {
                // Animate subtotal change
                subtotalElement.fadeOut(200, function() {
                    $(this).text('$' + (ele.val() * parseFloat(ele.closest('tr').find('[data-th="Price"]').text().replace('$', '')))).fadeIn(200);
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

    // Remove from cart functionality
    $(".remove-from-cart").click(function (e) {
        e.preventDefault();

        var ele = $(this);
        var row = ele.closest('tr');

        if(confirm("Are you sure you want to remove this item from your cart?")) {
            // Add loading state
            ele.prop('disabled', true);
            ele.html('<div class="loading-spinner" style="color: white;"></div> Removing...');

            $.ajax({
                url: '/remove-from-cart',
                method: "DELETE",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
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
                    '<div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 15px 15px 0 0;">' +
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
            notification.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }

    // Add stagger animation to product cards
    $('.product-card').each(function(index) {
        var card = $(this);
        setTimeout(function() {
            card.addClass('animate__animated animate__fadeInUp');
        }, index * 100);
    });

    // Checkout button animation
    $('.checkout-btn').click(function() {
        $(this).html('<div class="loading-spinner" style="color: white; margin-right: 10px;"></div> Processing...');
        $(this).prop('disabled', true);

        // Simulate checkout process
        setTimeout(function() {
            alert('Checkout functionality would be implemented here!\n\nTotal: ' + $('.cart-total-section h3 strong span').text());
        }, 2000);
    });

    // Enhanced dropdown cart functionality
    $('.cart-dropdown-btn').click(function() {
        // Add animation to dropdown
        $('.dropdown-menu').addClass('animate__animated animate__fadeInUp');
    });

    // Product card hover effects
    $('.product-card').hover(
        function() {
            $(this).addClass('animate__animated animate__pulse');
        },
        function() {
            $(this).removeClass('animate__animated animate__pulse');
        }
    );

    // Search functionality (if search input exists)
    $('.search-input').on('input', function() {
        var searchTerm = $(this).val().toLowerCase();
        $('.product-card').each(function() {
            var productName = $(this).find('.card-title').text().toLowerCase();
            if(productName.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Filter functionality (if filter buttons exist)
    $('.filter-btn').click(function() {
        var filterValue = $(this).data('filter');
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        if(filterValue === 'all') {
            $('.product-card').show();
        } else {
            $('.product-card').hide();
            $('.product-card[data-category="' + filterValue + '"]').show();
        }
    });

    // Wishlist functionality
    $('.wishlist-btn').click(function(e) {
        e.preventDefault();
        var btn = $(this);
        var icon = btn.find('i');

        if(icon.hasClass('fa-heart-o')) {
            icon.removeClass('fa-heart-o').addClass('fa-heart');
            btn.addClass('text-danger');
            showNotification('Added to wishlist!', 'success');
        } else {
            icon.removeClass('fa-heart').addClass('fa-heart-o');
            btn.removeClass('text-danger');
            showNotification('Removed from wishlist!', 'success');
        }
    });

    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if(target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });

    // Loading states for all buttons
    $('button[type="submit"], .btn').click(function() {
        var btn = $(this);
        if(!btn.hasClass('add-to-cart-btn') && !btn.hasClass('update-cart') && !btn.hasClass('remove-from-cart')) {
            btn.prop('disabled', true);
            btn.append(' <div class="loading-spinner" style="color: currentColor;"></div>');
        }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut(500);
    }, 5000);

    // Enhanced form validation
    $('form').on('submit', function(e) {
        var form = $(this);
        var isValid = true;

        form.find('input[required], select[required], textarea[required]').each(function() {
            if($(this).val() === '') {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if(!isValid) {
            e.preventDefault();
            showNotification('Please fill in all required fields.', 'error');
        }
    });

    // Real-time form validation
    $('input[required], select[required], textarea[required]').on('blur', function() {
        if($(this).val() === '') {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Enhanced image lazy loading
    if('IntersectionObserver' in window) {
        var imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if(entry.isIntersecting) {
                    var img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        $('.lazy').each(function() {
            imageObserver.observe(this);
        });
    }

    // Enhanced keyboard navigation
    $(document).on('keydown', function(e) {
        if(e.key === 'Escape') {
            $('.modal').modal('hide');
            $('.dropdown-menu').removeClass('show');
        }
    });

    // Enhanced focus management
    $('.btn, .form-control, a').on('focus', function() {
        $(this).addClass('focus-enhanced');
    }).on('blur', function() {
        $(this).removeClass('focus-enhanced');
    });

    // Performance monitoring
    if('performance' in window) {
        window.addEventListener('load', function() {
            setTimeout(function() {
                var perfData = performance.getEntriesByType('navigation')[0];
                console.log('Page load time:', perfData.loadEventEnd - perfData.loadEventStart, 'ms');
            }, 0);
        });
    }

    // Enhanced error handling
    window.addEventListener('error', function(e) {
        console.error('JavaScript error:', e.error);
        showNotification('An error occurred. Please refresh the page.', 'error');
    });

    // Enhanced AJAX error handling
    $(document).ajaxError(function(event, xhr, settings, thrownError) {
        console.error('AJAX error:', thrownError);
        showNotification('Network error occurred. Please try again.', 'error');
    });

    // Enhanced console logging for debugging
    console.log('🛒 Enhanced Cart System Loaded Successfully!');
    console.log('📊 Features: Animations, Notifications, AJAX, Validation, Accessibility');

});
