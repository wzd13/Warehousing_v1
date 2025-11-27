// Main JavaScript file for warehouse system

// Confirm delete actions
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#e74c3c';
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields');
            }
        });
    });
    
    // Stock movement form - prevent negative stock
    const movementForm = document.querySelector('form[action*="movements"]');
    if (movementForm) {
        movementForm.addEventListener('submit', function(e) {
            const movementType = document.getElementById('movement_type').value;
            const quantity = parseInt(document.getElementById('quantity').value);
            const itemSelect = document.getElementById('item_id');
            
            if (movementType === 'OUT' && itemSelect.selectedIndex > 0) {
                const selectedOption = itemSelect.options[itemSelect.selectedIndex];
                const stockText = selectedOption.text.match(/Stock: (\d+)/);
                if (stockText) {
                    const currentStock = parseInt(stockText[1]);
                    if (quantity > currentStock) {
                        e.preventDefault();
                        alert(`Insufficient stock! Available: ${currentStock}`);
                        return false;
                    }
                }
            }
        });
    }
});

// Show success message if redirected with success parameter
if (window.location.search.includes('success=1')) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-success';
    alert.textContent = 'Operation completed successfully!';
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alert, container.firstChild);
        setTimeout(() => alert.remove(), 5000);
    }
}

if (window.location.search.includes('deleted=1')) {
    const alert = document.createElement('div');
    alert.className = 'alert alert-success';
    alert.textContent = 'Item deleted successfully!';
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alert, container.firstChild);
        setTimeout(() => alert.remove(), 5000);
    }
}

