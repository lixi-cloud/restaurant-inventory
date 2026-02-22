// Custom JavaScript for the application

$(document).ready(function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Confirm delete actions
    $('.delete-form').on('submit', function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this item?')) {
            this.submit();
        }
    });

    // Add animation to cards on scroll
    $(window).scroll(function() {
        $('.card').each(function() {
            if (isElementInViewport($(this))) {
                $(this).addClass('animate__animated animate__fadeInUp');
            }
        });
    });

    // Check if element is in viewport
    function isElementInViewport(el) {
        var rect = el[0].getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    // Dynamic form fields for recipes
    $('#add-ingredient').click(function() {
        var index = $('.ingredient-row').length;
        var template = `
            <div class="row mb-3 ingredient-row animate__animated animate__fadeIn">
                <div class="col-md-5">
                    <select name="ingredients[${index}][id]" class="form-control" required>
                        <option value="">Select Ingredient</option>
                        ${ingredientOptions}
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="number" step="0.01" name="ingredients[${index}][quantity]" 
                           class="form-control" placeholder="Quantity" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-ingredient">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        $('#ingredients-container').append(template);
    });

    // Remove ingredient row
    $(document).on('click', '.remove-ingredient', function() {
        $(this).closest('.ingredient-row').addClass('animate__animated animate__fadeOut');
        setTimeout(() => {
            $(this).closest('.ingredient-row').remove();
        }, 500);
    });

    // Dynamic order items
    $('#add-order-item').click(function() {
        var index = $('.order-item-row').length;
        var template = `
            <div class="row mb-3 order-item-row animate__animated animate__fadeIn">
                <div class="col-md-5">
                    <select name="items[${index}][menu_item_id]" class="form-control menu-item-select" required>
                        <option value="">Select Menu Item</option>
                        ${menuItemOptions}
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="number" name="items[${index}][quantity]" 
                           class="form-control quantity-input" placeholder="Quantity" min="1" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger remove-order-item">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        $('#order-items-container').append(template);
    });

    // Remove order item
    $(document).on('click', '.remove-order-item', function() {
        $(this).closest('.order-item-row').addClass('animate__animated animate__fadeOut');
        setTimeout(() => {
            $(this).closest('.order-item-row').remove();
        }, 500);
    });

    // Check stock availability before submitting order
    $('#create-order-form').on('submit', function(e) {
        e.preventDefault();
        
        var items = [];
        $('.order-item-row').each(function() {
            var menuItemId = $(this).find('.menu-item-select').val();
            var quantity = $(this).find('.quantity-input').val();
            
            if (menuItemId && quantity) {
                items.push({
                    menu_item_id: menuItemId,
                    quantity: quantity
                });
            }
        });

        if (items.length === 0) {
            alert('Please add at least one item to the order.');
            return;
        }

        $.ajax({
            url: '/orders/check-availability',
            method: 'POST',
            data: {
                items: items,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.available) {
                    $('#create-order-form').off('submit').submit();
                } else {
                    var message = 'Some items are not available:\n';
                    response.unavailable_items.forEach(function(item) {
                        message += `\n- ${item.menu_item}: Need ${item.required} ${item.ingredient}, Available: ${item.available}`;
                    });
                    alert(message);
                }
            },
            error: function() {
                alert('Error checking availability. Please try again.');
            }
        });
    });

    // Update order status
    $('.update-status').click(function() {
        var status = $(this).data('status');
        var orderId = $(this).data('order-id');
        
        if (confirm('Are you sure you want to update the order status?')) {
            $.ajax({
                url: `/orders/${orderId}/status`,
                method: 'POST',
                data: {
                    status: status,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    location.reload();
                },
                error: function() {
                    alert('Error updating status. Please try again.');
                }
            });
        }
    });

    // Image preview
    $('#image').change(function() {
        var file = this.files[0];
        var reader = new FileReader();
        
        reader.onload = function(e) {
            $('#image-preview').attr('src', e.target.result);
            $('#image-preview').removeClass('d-none');
        }
        
        if (file) {
            reader.readAsDataURL(file);
        }
    });

    // Search functionality
    $('#search-input').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('.searchable-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // Print functionality
    $('#print-order').click(function() {
        window.print();
    });

    // Export to Excel
    $('#export-excel').click(function() {
        var table = $('.table').clone();
        table.find('.actions').remove();
        
        var csv = [];
        table.find('tr').each(function() {
            var row = [];
            $(this).find('td, th').each(function() {
                row.push('"' + $(this).text().trim() + '"');
            });
            csv.push(row.join(','));
        });
        
        var csvContent = csv.join('\n');
        var blob = new Blob([csvContent], { type: 'text/csv' });
        var url = window.URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'export.csv';
        a.click();
    });
});