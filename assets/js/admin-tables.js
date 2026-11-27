/**
 * ASOCIACIÓN HAVEN - GESTOR UNIVERSAL DE TABLAS Y DIRECTORIOS DE HAVEN ADMIN
 * - Búsqueda instantánea en vivo por cualquier columna
 * - Botón para seleccionar varios o todos los registros
 * - Botón contiguo para eliminar masivamente con confirmación
 * - Sincronización reactiva de contadores y estados
 */

document.addEventListener('DOMContentLoaded', function () {
    const tableForms = document.querySelectorAll('.admin-table-form');

    tableForms.forEach(form => {
        initAdminTable(form);
    });
});

function initAdminTable(form) {
    const table = form.querySelector('.haven-table');
    if (!table) return;

    const tbody = table.querySelector('tbody');
    if (!tbody) return;

    const selectToggleBtn = form.querySelector('.btn-select-toggle');
    const deleteBtn = form.querySelector('.btn-bulk-delete');
    const deleteCountBadge = form.querySelector('.bulk-count-badge');
    const selectAllCheckbox = form.querySelector('.haven-check-all');
    const searchInput = form.querySelector('.admin-search-input');
    const searchClearBtn = form.querySelector('.admin-search-clear');
    
    // Obtener total de columnas para la fila de "sin resultados"
    const colCount = table.querySelectorAll('thead th').length || 7;

    function getRowCheckboxes() {
        return Array.from(tbody.querySelectorAll('.haven-row-check'));
    }

    function getVisibleRowCheckboxes() {
        return getRowCheckboxes().filter(cb => {
            const tr = cb.closest('tr');
            return tr && tr.style.display !== 'none';
        });
    }

    // Actualizar estado de selección, botón de eliminar y botón maestro
    function updateSelectionState() {
        const allCheckboxes = getRowCheckboxes();
        const checkedCheckboxes = allCheckboxes.filter(cb => cb.checked);
        const visibleCheckboxes = getVisibleRowCheckboxes();
        const visibleChecked = visibleCheckboxes.filter(cb => cb.checked);

        const totalChecked = checkedCheckboxes.length;

        // Actualizar filas resaltadas
        allCheckboxes.forEach(cb => {
            const tr = cb.closest('tr');
            if (tr) {
                if (cb.checked) {
                    tr.classList.add('is-selected');
                } else {
                    tr.classList.remove('is-selected');
                }
            }
        });

        // Actualizar botón de eliminar
        if (deleteBtn) {
            if (totalChecked > 0) {
                deleteBtn.disabled = false;
                if (deleteCountBadge) {
                    deleteCountBadge.textContent = totalChecked;
                    deleteCountBadge.style.display = 'inline-block';
                }
            } else {
                deleteBtn.disabled = true;
                if (deleteCountBadge) {
                    deleteCountBadge.textContent = '0';
                    deleteCountBadge.style.display = 'none';
                }
            }
        }

        // Actualizar botón de selección ("Seleccionar todos" / "Deseleccionar")
        if (selectToggleBtn) {
            const textSpan = selectToggleBtn.querySelector('.select-text');
            const hasVisible = visibleCheckboxes.length > 0;
            const allVisibleChecked = hasVisible && visibleChecked.length === visibleCheckboxes.length;

            if (allVisibleChecked) {
                if (textSpan) textSpan.textContent = 'Deseleccionar todos';
                selectToggleBtn.classList.remove('btn-outline-purple');
                selectToggleBtn.classList.add('btn-primary');
            } else {
                if (textSpan) textSpan.textContent = 'Seleccionar todos';
                selectToggleBtn.classList.remove('btn-primary');
                selectToggleBtn.classList.add('btn-outline-purple');
            }
        }

        // Actualizar checkbox de cabecera si existe
        if (selectAllCheckbox) {
            const hasVisible = visibleCheckboxes.length > 0;
            if (!hasVisible || visibleChecked.length === 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            } else if (visibleChecked.length === visibleCheckboxes.length) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            }
        }
    }

    // Event listener en cada checkbox individual
    tbody.addEventListener('change', function (e) {
        if (e.target && e.target.classList.contains('haven-row-check')) {
            updateSelectionState();
        }
    });

    // Clic en el botón "Seleccionar todos / Deseleccionar todos"
    if (selectToggleBtn) {
        selectToggleBtn.addEventListener('click', function () {
            const visibleCheckboxes = getVisibleRowCheckboxes();
            if (visibleCheckboxes.length === 0) return;

            const allVisibleChecked = visibleCheckboxes.every(cb => cb.checked);
            const targetState = !allVisibleChecked;

            visibleCheckboxes.forEach(cb => {
                cb.checked = targetState;
            });

            updateSelectionState();
        });
    }

    // Checkbox maestro de cabecera
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            const targetState = this.checked;
            const visibleCheckboxes = getVisibleRowCheckboxes();

            visibleCheckboxes.forEach(cb => {
                cb.checked = targetState;
            });

            updateSelectionState();
        });
    }

    // Confirmación antes de enviar eliminación masiva
    form.addEventListener('submit', function (e) {
        const checkedCheckboxes = getRowCheckboxes().filter(cb => cb.checked);
        const count = checkedCheckboxes.length;

        if (count === 0) {
            e.preventDefault();
            alert('Por favor selecciona al menos un registro para eliminar.');
            return false;
        }

        const confirmMsg = `¿Estás seguro de que deseas eliminar permanentemente los ${count} registros seleccionados?\n\nEsta acción no se puede deshacer.`;
        if (!confirm(confirmMsg)) {
            e.preventDefault();
            return false;
        }
    });

    // BUSCADOR EN TIEMPO REAL
    if (searchInput) {
        let noResultsRow = null;

        function performSearch() {
            const query = searchInput.value.trim().toLowerCase();
            const rows = Array.from(tbody.querySelectorAll('tr:not(.no-search-results):not(.empty-initial-row)'));
            let visibleCount = 0;

            if (searchClearBtn) {
                searchClearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';
            }

            rows.forEach(tr => {
                // Obtener todo el texto de la fila excepto la columna del checkbox
                const cells = Array.from(tr.querySelectorAll('td:not(.col-check)'));
                const rowText = cells.map(td => td.textContent).join(' ').toLowerCase();

                if (!query || rowText.includes(query)) {
                    tr.style.display = '';
                    visibleCount++;
                } else {
                    tr.style.display = 'none';
                }
            });

            // Manejo de mensaje cuando no hay coincidencias
            if (visibleCount === 0 && rows.length > 0) {
                if (!noResultsRow) {
                    noResultsRow = document.createElement('tr');
                    noResultsRow.className = 'no-search-results';
                    noResultsRow.innerHTML = `
                        <td colspan="${colCount}" style="text-align: center; padding: 2.5rem; color: var(--haven-gray-text);">
                            <div style="font-weight: 700; font-size: 1rem; color: var(--haven-dark); margin-bottom: 0.25rem;">
                                No se encontraron resultados
                            </div>
                            <span style="font-size: 0.85rem;">
                                No hay coincidencias para "<strong style="color: var(--haven-purple);">${escapeHtml(query)}</strong>". Intenta con otro término.
                            </span>
                        </td>
                    `;
                    tbody.appendChild(noResultsRow);
                } else {
                    noResultsRow.querySelector('strong').textContent = query;
                    noResultsRow.style.display = '';
                }
            } else if (noResultsRow) {
                noResultsRow.style.display = 'none';
            }

            updateSelectionState();
        }

        searchInput.addEventListener('input', performSearch);

        if (searchClearBtn) {
            searchClearBtn.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.focus();
                performSearch();
            });
        }
    }

    // Inicializar estado inicial
    updateSelectionState();
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text || '';
    return div.innerHTML;
}
