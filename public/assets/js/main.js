// Gestionar tema oscuro/claro
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const html = document.documentElement;

    // Cargar tema guardado o por defecto
    const savedTheme = localStorage.getItem('theme') || 'light';
    html.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    // Cambiar tema
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }

    // Cerrar alertas
    document.querySelectorAll('.alert-close').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.alert').remove();
        });
    });
});

function updateThemeIcon(theme) {
    const icon = document.getElementById('themeToggle');
    if (icon) {
        icon.textContent = theme === 'light' ? '🌙' : '☀️';
    }
}

// Confirmar eliminación
function confirmDelete() {
    return confirm('¿Está seguro de que desea eliminar este registro? Esta acción no se puede deshacer.');
}

// Exportar datos
function exportData(format) {
    const search = new URLSearchParams(window.location.search).get('search') || '';
    const url = format === 'pdf' 
        ? `export_pdf.php?search=${encodeURIComponent(search)}`
        : `export_excel.php?search=${encodeURIComponent(search)}`;
    window.location.href = url;
}

// Mostrar modal de importación
function showImportModal() {
    document.getElementById('importModal').classList.add('show');
}

function closeImportModal() {
    document.getElementById('importModal').classList.remove('show');
}

// Cerrar modal al hacer clic fuera
window.addEventListener('click', function(event) {
    const modal = document.getElementById('importModal');
    if (event.target === modal) {
        modal.classList.remove('show');
    }
});

// Validar formulario antes de enviar
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    let isValid = true;
    const fields = form.querySelectorAll('[required]');

    fields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = 'var(--danger)';
            isValid = false;
        } else {
            field.style.borderColor = '';
        }
    });

    return isValid;
}

// Limpiar errores cuando se enfoca un campo
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-control').forEach(field => {
        field.addEventListener('focus', function() {
            this.style.borderColor = '';
        });
    });
});

// Paginación
function goToPage(page) {
    const url = new URL(window.location);
    url.searchParams.set('page', page);
    window.location = url.toString();
}

// Búsqueda
function performSearch(searchValue) {
    const url = new URL(window.location);
    url.searchParams.set('search', searchValue);
    url.searchParams.set('page', '1');
    window.location = url.toString();
}

// Ordenar tabla
function sortTable(field) {
    const url = new URL(window.location);
    const currentSort = url.searchParams.get('orderBy');
    const currentOrder = url.searchParams.get('order') || 'ASC';

    if (currentSort === field) {
        url.searchParams.set('order', currentOrder === 'ASC' ? 'DESC' : 'ASC');
    } else {
        url.searchParams.set('orderBy', field);
        url.searchParams.set('order', 'ASC');
    }

    url.searchParams.set('page', '1');
    window.location = url.toString();
}
