/* =====================================================================
 * cPanel MySQL Adapter for Jannat Fashion Ultimate ERP
 * Drop-in replacement for @supabase/supabase-js targeting ./api.php
 * ===================================================================== */
(function (global) {
  'use strict';

  async function apiPost(action, body) {
    var lastErr = null;
    for (var attempt = 0; attempt < 2; attempt++) {
      try {
        var res = await fetch('./api.php?action=' + encodeURIComponent(action), {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body || {})
        });
        var data = await res.json().catch(function () { return {}; });
        if (!res.ok && !data.error) {
          data.error = { message: 'HTTP ' + res.status };
        }
        if (res.status === 401 && data.error && data.error.code === 'UNAUTHORIZED') {
          try {
            if (typeof global.handleLogout === 'function' && global.currentUser) {
              global.handleLogout();
            }
          } catch (e) {}
        }
        return data;
      } catch (e) {
        lastErr = e;
        if (attempt < 1) await new Promise(function (r) { setTimeout(r, 400); });
      }
    }
    return { data: null, error: { message: (lastErr && lastErr.message) || 'Network error' } };
  }

  function QueryBuilder(table) {
    this._table = table;
    this._op = 'select';
    this._payload = null;
    this._filters = [];
    this._orders = [];
    this._limit = null;
    this._range = null;
    this._single = false;
  }

  QueryBuilder.prototype.select = function () { return this; };
  QueryBuilder.prototype.insert = function (payload) { this._op = 'insert'; this._payload = payload; return this; };
  QueryBuilder.prototype.upsert = function (payload) { this._op = 'upsert'; this._payload = payload; return this; };
  QueryBuilder.prototype.update = function (payload) { this._op = 'update'; this._payload = payload; return this; };
  QueryBuilder.prototype.delete = function () { this._op = 'delete'; return this; };

  QueryBuilder.prototype.eq    = function (col, val) { this._filters.push({ type: 'eq',    col: col, val: val }); return this; };
  QueryBuilder.prototype.neq   = function (col, val) { this._filters.push({ type: 'neq',   col: col, val: val }); return this; };
  QueryBuilder.prototype.gt    = function (col, val) { this._filters.push({ type: 'gt',    col: col, val: val }); return this; };
  QueryBuilder.prototype.gte   = function (col, val) { this._filters.push({ type: 'gte',   col: col, val: val }); return this; };
  QueryBuilder.prototype.lt    = function (col, val) { this._filters.push({ type: 'lt',    col: col, val: val }); return this; };
  QueryBuilder.prototype.lte   = function (col, val) { this._filters.push({ type: 'lte',   col: col, val: val }); return this; };
  QueryBuilder.prototype.like  = function (col, val) { this._filters.push({ type: 'like',  col: col, val: val }); return this; };
  QueryBuilder.prototype.ilike = function (col, val) { this._filters.push({ type: 'ilike', col: col, val: val }); return this; };
  QueryBuilder.prototype.is    = function (col, val) { this._filters.push({ type: 'is',    col: col, val: val }); return this; };
  QueryBuilder.prototype.in    = function (col, vals) { this._filters.push({ type: 'in',   col: col, val: vals }); return this; };

  QueryBuilder.prototype.order = function (col, opts) {
    this._orders.push({ col: col, asc: !(opts && opts.ascending === false) });
    return this;
  };
  QueryBuilder.prototype.limit = function (n) { this._limit = n; return this; };
  QueryBuilder.prototype.range = function (from, to) { this._range = { from: from, to: to }; return this; };
  QueryBuilder.prototype.maybeSingle = function () { this._single = true; return this._exec(); };
  QueryBuilder.prototype.single = function () { this._single = true; return this._exec(); };

  QueryBuilder.prototype._exec = function () {
    return apiPost('db', {
      table: this._table,
      op: this._op,
      payload: this._payload,
      filters: this._filters,
      orders: this._orders,
      limit: this._limit,
      range: this._range,
      single: this._single
    });
  };
  QueryBuilder.prototype.then = function (resolve, reject) {
    return this._exec().then(resolve, reject);
  };

  global.cpanelErpApi = {
    ping: function () { return apiPost('ping', {}); },
    me: function () { return apiPost('auth_me', {}); },
    login: function (email, password) { return apiPost('auth_login', { email: email, password: password }); },
    logout: function () { return apiPost('auth_logout', {}); }
  };

  global.supabase = {
    createClient: function () {
      return {
        from: function (table) { return new QueryBuilder(table); }
      };
    }
  };
})(window);
