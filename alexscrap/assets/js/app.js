/**
 * ScrapArte — app.js
 * Validación JS + funciones generales
 */

'use strict';

// ================================================
// UTILIDADES
// ================================================
const $ = (sel, ctx = document) => ctx.querySelector(sel);
const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];
const esc = v => String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');

// ================================================
// VALIDACIÓN DE FORMULARIOS
// ================================================
const SA = {

  // Reglas: { campo: [fn, msg], ... }
  rules: {},

  /**
   * Mostrar error en campo
   */
  showError(field, msg) {
    field.classList.add('error');
    let el = field.parentElement.querySelector('.field-error');
    if (!el) {
      el = document.createElement('span');
      el.className = 'field-error';
      field.parentElement.appendChild(el);
    }
    el.innerHTML = `<span>⚠</span> ${msg}`;
  },

  clearError(field) {
    field.classList.remove('error');
    const el = field.parentElement.querySelector('.field-error');
    if (el) el.remove();
  },

  /**
   * Validar un campo
   */
  validateField(field) {
    const name = field.name;
    if (!this.rules[name]) return true;
    const [fn, msg] = this.rules[name];
    if (!fn(field.value)) {
      this.showError(field, msg);
      return false;
    }
    this.clearError(field);
    return true;
  },

  /**
   * Agregar regla inline
   */
  addRule(name, fn, msg) {
    this.rules[name] = [fn, msg];
    const field = document.querySelector(`[name="${name}"]`);
    if (field) {
      field.addEventListener('blur', () => this.validateField(field));
      field.addEventListener('input', () => {
        if (field.classList.contains('error')) this.validateField(field);
      });
    }
  },

  /**
   * Validar todos los campos de un form
   */
  validateForm(form) {
    let valid = true;
    $$('[name]', form).forEach(field => {
      if (!this.validateField(field)) valid = false;
    });
    return valid;
  }
};

// ================================================
// REGLAS COMUNES REUTILIZABLES
// ================================================
const VALIDATORS = {
  required:   v => v.trim() !== '',
  minLen:    n => v => v.trim().length >= n,
  maxLen:    n => v => v.trim().length <= n,
  numeric:    v => v !== '' && !isNaN(Number(v)),
  positive:   v => v !== '' && Number(v) > 0,
  nonNeg:     v => v !== '' && Number(v) >= 0,
  integer:    v => v !== '' && Number.isInteger(Number(v)),
  email:      v => v === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),
  phone:      v => v === '' || /^[\d\s\-+()]{6,20}$/.test(v),
  noPunct:    v => !/[.,;!?]/.test(v),
  alpha:      v => /^[a-záéíóúñA-ZÁÉÍÓÚÑ\s]+$/.test(v.trim()),
};

// ================================================
// INICIALIZAR VALIDACIÓN POR ATRIBUTOS
// ================================================
function initFormValidation() {
  $$('form[data-validate]').forEach(form => {
    $$('[required]', form).forEach(field => {
      SA.addRule(field.name, VALIDATORS.required, 'Este campo es obligatorio.');
    });

    $$('[data-min]', form).forEach(field => {
      const n = Number(field.dataset.min);
      SA.addRule(field.name, VALIDATORS.minLen(n), `Mínimo ${n} caracteres.`);
    });

    $$('[data-type="number"]', form).forEach(field => {
      SA.addRule(field.name, VALIDATORS.numeric, 'Debe ser un número válido.');
    });

    $$('[data-type="positive"]', form).forEach(field => {
      SA.addRule(field.name, VALIDATORS.positive, 'Debe ser mayor que 0.');
    });

    $$('[data-type="nonneg"]', form).forEach(field => {
      SA.addRule(field.name, VALIDATORS.nonNeg, 'No puede ser negativo.');
    });

    $$('[type="email"]', form).forEach(field => {
      if (field.name) SA.addRule(field.name, VALIDATORS.email, 'Email inválido.');
    });

    form.addEventListener('submit', e => {
      const valid = SA.validateForm(form);
      if (!valid) {
        e.preventDefault();
        // Scroll al primer error
        const first = form.querySelector('.error');
        if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } else {
        // Deshabilitar botón para evitar doble envío
        const btn = form.querySelector('[type="submit"]');
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span class="spinner"></span> Guardando…';
        }
      }
    });
  });
}

// ================================================
// VALIDACIÓN DE CONTRASEÑAS
// ================================================
function initPasswordValidation() {
  const pass  = document.querySelector('[name="contrasena"]');
  const pass2 = document.querySelector('[name="contrasena2"]');
  if (!pass || !pass2) return;

  pass.addEventListener('input', () => {
    const v = pass.value;
    if (v.length > 0 && v.length < 6) {
      SA.showError(pass, 'La contraseña debe tener al menos 6 caracteres.');
    } else {
      SA.clearError(pass);
    }
    if (pass2.value) checkMatch();
  });

  pass2.addEventListener('input', checkMatch);

  function checkMatch() {
    if (pass.value !== pass2.value) {
      SA.showError(pass2, 'Las contraseñas no coinciden.');
    } else {
      SA.clearError(pass2);
    }
  }
}

// ================================================
// CONFIRMACIÓN DE ELIMINACIÓN
// ================================================
function initDeleteConfirm() {
  $$('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      const msg = el.dataset.confirm || '¿Seguro que deseas eliminar este registro?';
      if (!confirm(msg)) e.preventDefault();
    });
  });
}

// ================================================
// AUTO-DISMISS ALERTS
// ================================================
function initAlerts() {
  $$('.alert[data-dismiss]').forEach(alert => {
    const ms = Number(alert.dataset.dismiss) || 4000;
    setTimeout(() => {
      alert.style.transition = 'opacity 0.4s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 400);
    }, ms);
  });
}

// ================================================
// CAMPO USUARIO: solo letras, números, _ sin puntos
// ================================================
function initUsernameField() {
  const field = document.querySelector('[name="usuario"]');
  if (!field) return;
  field.addEventListener('input', () => {
    // Permitir solo alfanuméricos y guión bajo
    field.value = field.value.replace(/[^a-zA-Z0-9_]/g, '');
  });
  field.addEventListener('blur', () => {
    if (field.value.length < 4) {
      SA.showError(field, 'El usuario debe tener al menos 4 caracteres (letras, números, _).');
    } else {
      SA.clearError(field);
    }
  });
}

// ================================================
// NÚMERO — solo positivos
// ================================================
function initNumericFields() {
  $$('[data-type="positive"], [data-type="nonneg"]').forEach(field => {
    field.addEventListener('input', () => {
      if (field.value < 0) field.value = 0;
    });
  });
}

// ================================================
// CARRITO DE VENTAS
// ================================================
const Carrito = {
  items: [],

  add(producto) {
    const exists = this.items.find(i => i.idproducto === producto.idproducto);
    if (exists) {
      if (exists.cantidad < producto.stock) {
        exists.cantidad++;
        this.render();
      } else {
        if (typeof showToast === 'function') {
          showToast('Sin stock suficiente', `No hay suficiente stock disponible (máximo: ${producto.stock}).`, 'warning');
        } else {
          alert('No hay suficiente stock disponible. Máximo: ' + producto.stock);
        }
      }
    } else {
      this.items.push({
        idproducto: producto.idproducto,
        nombre:     producto.nombreproducto,
        marca:      producto.marca || '',
        imagen:     producto.imagen_url || null,
        precio:     parseFloat(producto.precio),
        stock:      parseInt(producto.stock),
        cantidad:   1,
      });
      this.render();
    }
  },

  remove(idx) {
    this.items.splice(idx, 1);
    this.render();
  },

  /** val: nuevo valor absoluto (tanto de escribir a mano como de +/-) */
  updateQty(idx, val) {
    const item = this.items[idx];
    if (!item) return;
    let qty = parseInt(val);
    let avisar = false;

    if (isNaN(qty) || qty < 1) { qty = 1; }
    if (qty > item.stock) { qty = item.stock; avisar = true; }

    item.cantidad = qty;
    this.render();

    if (avisar && typeof showToast === 'function') {
      showToast('No hay suficiente stock disponible', `Stock máximo de "${item.nombre}": ${item.stock} unidades.`, 'warning');
    }
  },

  step(idx, delta) {
    const item = this.items[idx];
    if (!item) return;
    this.updateQty(idx, item.cantidad + delta);
  },

  total() {
    return this.items.reduce((s, i) => s + i.precio * i.cantidad, 0);
  },

  render() {
    const tbody = document.getElementById('carrito-tbody');
    const totalEl = document.getElementById('carrito-total');
    const emptyMsg = document.getElementById('carrito-empty');
    const hiddenWrap = document.getElementById('carrito-hidden');
    const btnGuardar = document.getElementById('btn-guardar-venta');

    if (!tbody) return;

    if (this.items.length === 0) {
      tbody.innerHTML = '';
      if (emptyMsg) emptyMsg.style.display = 'block';
      if (totalEl) totalEl.textContent = 'Bs 0.00';
      if (hiddenWrap) hiddenWrap.innerHTML = '';
      if (btnGuardar) btnGuardar.disabled = true;
      return;
    }

    if (emptyMsg) emptyMsg.style.display = 'none';
    if (btnGuardar) btnGuardar.disabled = false;

    tbody.innerHTML = this.items.map((item, i) => `
      <tr>
        <td>
          <div class="prod-cell">
            ${item.imagen
              ? `<img class="prod-thumb" src="${esc(item.imagen)}" alt="">`
              : `<div class="ssi-thumb-empty"><i class="bi bi-image"></i></div>`}
            <div>
              <strong>${esc(item.nombre)}</strong>
              ${item.marca ? `<br><span class="text-muted small">${esc(item.marca)}</span>` : ''}
            </div>
          </div>
        </td>
        <td>
          <div class="qty-stepper">
            <button type="button" tabindex="-1" onclick="Carrito.step(${i}, -1)">−</button>
            <input type="number"
              value="${item.cantidad}" min="1" max="${item.stock}"
              onchange="Carrito.updateQty(${i}, this.value)"
              oninput="Carrito.updateQty(${i}, this.value)">
            <button type="button" tabindex="-1" onclick="Carrito.step(${i}, 1)">+</button>
          </div>
        </td>
        <td>Bs ${item.precio.toFixed(2)}</td>
        <td><strong>Bs ${(item.precio * item.cantidad).toFixed(2)}</strong></td>
        <td>
          <button type="button" class="btn btn-red btn-xs"
            onclick="Carrito.remove(${i})">✕</button>
        </td>
      </tr>
    `).join('');

    const t = this.total();
    if (totalEl) totalEl.textContent = 'Bs ' + t.toFixed(2);

    // Campos ocultos para el POST
    if (hiddenWrap) {
      hiddenWrap.innerHTML = this.items.map((item, i) => `
        <input type="hidden" name="productos[]"  value="${item.idproducto}">
        <input type="hidden" name="cantidades[]" value="${item.cantidad}">
        <input type="hidden" name="precios[]"    value="${item.precio}">
      `).join('');
    }
  }
};

// ================================================
// AUTOCOMPLETADO PARA BÚSQUEDA DE PRODUCTOS
// ================================================
function initProductSearch() {
  const input = document.getElementById('buscar-producto');
  const list  = document.getElementById('autocomplete-list');
  if (!input || !list) return;

  const estadoTxt = { ok: 'Disponible', bajo: 'Stock crítico', cero: 'Sin stock' };

  let timer;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    const q = input.value.trim();
    if (q.length < 2) { list.style.display = 'none'; return; }
    timer = setTimeout(() => {
      // Usa el mismo buscador "inteligente" que el resto del sistema:
      // por nombre, marca, código o categoría, con el estado de stock
      // ya calculado — así se puede ver de un vistazo, por ejemplo,
      // todas las variantes de "cartulina" o toda una marca ("faber").
      fetch(BASE_URL + '/api/stock?q=' + encodeURIComponent(q))
        .then(r => r.json())
        .then(productos => {
          if (!productos.length) {
            list.innerHTML = '<div class="stock-search-empty">Sin resultados para "' + esc(q) + '"</div>';
            list.style.display = 'block';
            return;
          }
          list.innerHTML = productos.map(p => {
            const sinStock = p.estado === 'cero';
            return `
            <div class="autocomplete-item ${sinStock ? 'is-disabled' : ''}"
              data-prod='${JSON.stringify(p).replace(/'/g,"&#39;")}'>
              ${p.imagen_url ? `<img class="prod-thumb" src="${esc(p.imagen_url)}" alt="">`
                             : `<div class="ssi-thumb-empty"><i class="bi bi-image"></i></div>`}
              <div style="flex:1;min-width:0">
                <div><strong>${esc(p.nombreproducto)}</strong>${p.marca ? `<span class="text-muted"> — ${esc(p.marca)}</span>` : ''}</div>
                <div class="ssi-sub">${esc(p.nombrecat || 'Sin categoría')}${p.codigo ? ' · ' + esc(p.codigo) : ''}</div>
              </div>
              <div style="text-align:right;flex-shrink:0">
                <span class="prod-price">Bs ${parseFloat(p.precio).toFixed(2)}</span><br>
                <span class="ssi-status st-${p.estado}">${p.stock} uds. · ${estadoTxt[p.estado]}</span>
              </div>
            </div>
          `; }).join('');
          list.style.display = 'block';
          $$('.autocomplete-item', list).forEach(el => {
            el.addEventListener('click', () => {
              const prod = JSON.parse(el.dataset.prod);
              if (prod.estado === 'cero') {
                if (typeof showToast === 'function') {
                  showToast('Sin stock', `"${prod.nombreproducto}" no tiene unidades disponibles.`, 'error');
                }
                return;
              }
              Carrito.add(prod);
              input.value = '';
              list.style.display = 'none';
            });
          });
        })
        .catch(() => { list.style.display = 'none'; });
    }, 250);
  });

  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !list.contains(e.target)) {
      list.style.display = 'none';
    }
  });
}

// ================================================
// BUSCADOR DE STOCK — Dashboard
// ================================================
function initStockSearch() {
  const input = $('#stockSearchInput');
  const results = $('#stockSearchResults');
  const clearBtn = $('#stockSearchClear');
  if (!input || !results) return;

  let timer = null;

  function renderEstado(estado) {
    if (estado === 'cero')  return '<span class="ssi-status st-cero">Sin stock</span>';
    if (estado === 'bajo')  return '<span class="ssi-status st-bajo">Stock crítico</span>';
    return '<span class="ssi-status st-ok">Disponible</span>';
  }

  function hide() {
    results.classList.remove('show');
    results.innerHTML = '';
  }

  input.addEventListener('input', () => {
    const q = input.value.trim();
    clearBtn.style.display = q ? 'block' : 'none';
    clearTimeout(timer);
    if (q.length < 2) { hide(); return; }
    timer = setTimeout(() => {
      fetch(`${BASE_URL}/api/stock?q=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(data => {
          if (!data.length) {
            results.innerHTML = '<div class="stock-search-empty">Sin resultados para "' + esc(q) + '"</div>';
            results.classList.add('show');
            return;
          }
          results.innerHTML = data.map(p => `
            <div class="stock-search-item">
              ${p.imagen_url ? `<img class="ssi-thumb" src="${esc(p.imagen_url)}" alt="">`
                             : `<div class="ssi-thumb-empty"><i class="bi bi-image"></i></div>`}
              <div style="flex:1;min-width:0">
                <div class="ssi-name">${esc(p.nombreproducto)}${p.marca ? ' <span class="text-muted small">— ' + esc(p.marca) + '</span>' : ''}${p.codigo ? '<span class="ssi-code">' + esc(p.codigo) + '</span>' : ''}</div>
                <div class="ssi-sub">${esc(p.nombrecat || 'Sin categoría')}${p.nombresubcat ? ' › ' + esc(p.nombresubcat) : ''} · Bs ${parseFloat(p.precio).toFixed(2)} · ${p.stock} uds.</div>
              </div>
              ${renderEstado(p.estado)}
            </div>
          `).join('');
          results.classList.add('show');
        })
        .catch(() => hide());
    }, 250);
  });

  clearBtn.addEventListener('click', () => {
    input.value = '';
    clearBtn.style.display = 'none';
    hide();
    input.focus();
  });

  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !results.contains(e.target)) hide();
  });
}

// ================================================
// MODO CLARO / OSCURO
// ================================================
function initThemeToggle() {
  const btn = $('#themeToggleBtn');
  if (!btn) return;
  const applyIcon = () => {
    const isLight = document.documentElement.getAttribute('data-theme') === 'light';
    btn.textContent = isLight ? '🌙' : '☀️';
    btn.title = isLight ? 'Cambiar a modo oscuro' : 'Cambiar a modo claro';
  };
  applyIcon();
  btn.addEventListener('click', () => {
    const isLight = document.documentElement.getAttribute('data-theme') === 'light';
    if (isLight) {
      document.documentElement.removeAttribute('data-theme');
      localStorage.setItem('scraparte-theme', 'dark');
    } else {
      document.documentElement.setAttribute('data-theme', 'light');
      localStorage.setItem('scraparte-theme', 'light');
    }
    applyIcon();
  });
}

// ================================================
// INIT
// ================================================
document.addEventListener('DOMContentLoaded', () => {
  initFormValidation();
  initPasswordValidation();
  initDeleteConfirm();
  initAlerts();
  initUsernameField();
  initNumericFields();
  initProductSearch();
  initStockSearch();
  initThemeToggle();
  Carrito.render();
});
