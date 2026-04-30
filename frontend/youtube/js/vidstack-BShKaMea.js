const I = Symbol(0);
let zt = !1,
  me = !1,
  P = null,
  at = null,
  L = null,
  k = 0,
  ut = [],
  ve = {};
const is = () => {},
  ft = 0,
  tn = 1,
  qt = 2,
  Yt = 3;
function rs() {
  (zt = !0), queueMicrotask(en);
}
function en() {
  if (!ut.length) {
    zt = !1;
    return;
  }
  me = !0;
  for (let t = 0; t < ut.length; t++) ut[t].$st !== ft && os(ut[t]);
  (ut = []), (zt = !1), (me = !1);
}
function os(t) {
  let e = [t];
  for (; (t = t[I]); ) t.$e && t.$st !== ft && e.push(t);
  for (let n = e.length - 1; n >= 0; n--) Ce(e[n]);
}
function ls(t) {
  const e = Kt();
  return xt(e, t.length ? t.bind(null, ht.bind(e)) : t, null);
}
function cs(t) {
  return xt(P, t, null);
}
function nn(t) {
  return xt(null, t, null);
}
function as() {
  me || en();
}
function ye() {
  return P;
}
function B(t, e) {
  try {
    return xt(e, t, null);
  } catch (n) {
    be(e, n);
    return;
  }
}
function sn(t, e = P) {
  return e?.$cx[t];
}
function us(t, e, n = P) {
  n && (n.$cx = { ...n.$cx, [t]: e });
}
function At(t) {
  if (!t || !P) return t || is;
  const e = P;
  return (
    e.$d
      ? Array.isArray(e.$d)
        ? e.$d.push(t)
        : (e.$d = [e.$d, t])
      : (e.$d = t),
    function () {
      e.$st !== Yt &&
        (t.call(null),
        Zt(e.$d)
          ? (e.$d = null)
          : Array.isArray(e.$d) && e.$d.splice(e.$d.indexOf(t), 1));
    }
  );
}
function ht(t = !0) {
  if (this.$st !== Yt) {
    if (this.$h)
      if (Array.isArray(this.$h))
        for (let e = this.$h.length - 1; e >= 0; e--) ht.call(this.$h[e]);
      else ht.call(this.$h);
    if (t) {
      const e = this[I];
      e &&
        (Array.isArray(e.$h)
          ? e.$h.splice(e.$h.indexOf(this), 1)
          : (e.$h = null)),
        fs(this);
    }
  }
}
function fs(t) {
  (t.$st = Yt),
    t.$d && rn(t),
    t.$s && Ee(t, 0),
    (t[I] = null),
    (t.$s = null),
    (t.$o = null),
    (t.$h = null),
    (t.$cx = ve),
    (t.$eh = null);
}
function rn(t) {
  try {
    if (Array.isArray(t.$d))
      for (let e = t.$d.length - 1; e >= 0; e--) {
        const n = t.$d[e];
        n.call(n);
      }
    else t.$d.call(t.$d);
    t.$d = null;
  } catch (e) {
    be(t, e);
  }
}
function xt(t, e, n) {
  const s = P,
    i = at;
  (P = t), (at = n);
  try {
    return e.call(t);
  } finally {
    (P = s), (at = i);
  }
}
function be(t, e) {
  if (!t || !t.$eh) throw e;
  let n = 0,
    s = t.$eh.length,
    i = e;
  for (n = 0; n < s; n++)
    try {
      t.$eh[n](i);
      break;
    } catch (r) {
      i = r;
    }
  if (n === s) throw i;
}
function we() {
  return this.$st === Yt
    ? this.$v
    : (at &&
        !this.$e &&
        (!L && at.$s && at.$s[k] == this
          ? k++
          : L
          ? L.push(this)
          : (L = [this])),
      this.$c && Ce(this),
      this.$v);
}
function on(t) {
  const e = Zt(t) ? t(this.$v) : t;
  if (this.$ch(this.$v, e) && ((this.$v = e), this.$o))
    for (let n = 0; n < this.$o.length; n++) un(this.$o[n], qt);
  return this.$v;
}
const Ae = function () {
    (this[I] = null), (this.$h = null), P && P.append(this);
  },
  tt = Ae.prototype;
(tt.$cx = ve),
  (tt.$eh = null),
  (tt.$c = null),
  (tt.$d = null),
  (tt.append = function (t) {
    (t[I] = this),
      this.$h
        ? Array.isArray(this.$h)
          ? this.$h.push(t)
          : (this.$h = [this.$h, t])
        : (this.$h = t),
      (t.$cx = t.$cx === ve ? this.$cx : { ...this.$cx, ...t.$cx }),
      this.$eh && (t.$eh = t.$eh ? [...t.$eh, ...this.$eh] : this.$eh);
  }),
  (tt.dispose = function () {
    ht.call(this);
  });
function Kt() {
  return new Ae();
}
const ln = function (e, n, s) {
    Ae.call(this),
      (this.$st = n ? qt : ft),
      (this.$i = !1),
      (this.$e = !1),
      (this.$s = null),
      (this.$o = null),
      (this.$v = e),
      n && (this.$c = n),
      s && s.dirty && (this.$ch = s.dirty);
  },
  xe = ln.prototype;
Object.setPrototypeOf(xe, tt), (xe.$ch = hs), (xe.call = we);
function _e(t, e, n) {
  return new ln(t, e, n);
}
function hs(t, e) {
  return t !== e;
}
function Zt(t) {
  return typeof t == "function";
}
function Ce(t) {
  if (t.$st === tn)
    for (let e = 0; e < t.$s.length && (Ce(t.$s[e]), t.$st !== qt); e++);
  t.$st === qt ? cn(t) : (t.$st = ft);
}
function ds(t) {
  t.$h && ht.call(t, !1), t.$d && rn(t), (t.$eh = t[I] ? t[I].$eh : null);
}
function cn(t) {
  let e = L,
    n = k;
  (L = null), (k = 0);
  try {
    ds(t);
    const s = xt(t, t.$c, t);
    an(t), !t.$e && t.$i ? on.call(t, s) : ((t.$v = s), (t.$i = !0));
  } catch (s) {
    an(t), be(t, s);
  } finally {
    (L = e), (k = n), (t.$st = ft);
  }
}
function an(t) {
  if (L) {
    if ((t.$s && Ee(t, k), t.$s && k > 0)) {
      t.$s.length = k + L.length;
      for (let n = 0; n < L.length; n++) t.$s[k + n] = L[n];
    } else t.$s = L;
    let e;
    for (let n = k; n < t.$s.length; n++)
      (e = t.$s[n]), e.$o ? e.$o.push(t) : (e.$o = [t]);
  } else t.$s && k < t.$s.length && (Ee(t, k), (t.$s.length = k));
}
function un(t, e) {
  if (
    !(t.$st >= e) &&
    (t.$e && t.$st === ft && (ut.push(t), zt || rs()), (t.$st = e), t.$o)
  )
    for (let n = 0; n < t.$o.length; n++) un(t.$o[n], tn);
}
function Ee(t, e) {
  let n, s;
  for (let i = e; i < t.$s.length; i++)
    (n = t.$s[i]),
      n.$o &&
        ((s = n.$o.indexOf(t)), (n.$o[s] = n.$o[n.$o.length - 1]), n.$o.pop());
}
function Se(...t) {}
function fn(t) {
  return t === null;
}
function Xt(t) {
  return typeof t > "u";
}
function ps(t) {
  return fn(t) || Xt(t);
}
function $s(t) {
  return t?.constructor === Object;
}
function gs(t) {
  return typeof t == "number" && !Number.isNaN(t);
}
function Te(t) {
  return typeof t == "string";
}
function ms(t) {
  return typeof t == "boolean";
}
function Oe(t) {
  return typeof t == "function";
}
function ke(t) {
  return Array.isArray(t);
}
const vs = Event,
  hn = Symbol("DOM_EVENT");
class Ne extends vs {
  [hn] = !0;
  detail;
  triggers = new ys();
  get trigger() {
    return this.triggers.source;
  }
  get originEvent() {
    return this.triggers.origin;
  }
  get isOriginTrusted() {
    return this.triggers.origin?.isTrusted ?? !1;
  }
  constructor(e, ...n) {
    super(e, n[0]), (this.detail = n[0]?.detail);
    const s = n[0]?.trigger;
    s && this.triggers.add(s);
  }
}
class ys {
  chain = [];
  get source() {
    return this.chain[0];
  }
  get origin() {
    return this.chain[this.chain.length - 1];
  }
  add(e) {
    this.chain.push(e), bs(e) && this.chain.push(...e.triggers);
  }
  remove(e) {
    return this.chain.splice(this.chain.indexOf(e), 1)[0];
  }
  has(e) {
    return this.chain.some((n) => n === e);
  }
  hasType(e) {
    return !!this.findType(e);
  }
  findType(e) {
    return this.chain.find((n) => n.type === e);
  }
  walk(e) {
    for (const n of this.chain) {
      const s = e(n);
      if (s) return [n, s];
    }
  }
  [Symbol.iterator]() {
    return this.chain.values();
  }
}
function bs(t) {
  return !!t?.[hn];
}
class ws extends EventTarget {
  $ts__events;
  addEventListener(e, n, s) {
    return super.addEventListener(e, n, s);
  }
  removeEventListener(e, n, s) {
    return super.removeEventListener(e, n, s);
  }
}
function dn(t, e, n, s) {
  return t.addEventListener(e, n, s), At(() => t.removeEventListener(e, n, s));
}
class As {
  #t;
  #e;
  get signal() {
    return this.#e.signal;
  }
  constructor(e) {
    (this.#t = e), (this.#e = new AbortController()), At(this.abort.bind(this));
  }
  add(e, n, s) {
    if (this.signal.aborted) throw Error("aborted");
    return (
      this.#t.addEventListener(e, n, {
        ...s,
        signal: s?.signal ? xs(this.signal, s.signal) : this.signal,
      }),
      this
    );
  }
  remove(e, n) {
    return this.#t.removeEventListener(e, n), this;
  }
  abort(e) {
    this.#e.abort(e);
  }
}
function xs(...t) {
  const e = new AbortController(),
    n = { signal: e.signal };
  function s(i) {
    e.abort(i.target.reason);
  }
  for (const i of t) {
    if (i.aborted) {
      e.abort(i.reason);
      break;
    }
    i.addEventListener("abort", s, n);
  }
  return e.signal;
}
function _s(t) {
  return !!t?.type.startsWith("touch");
}
function Re(t) {
  return !!t?.type.startsWith("key");
}
function Cs(t) {
  return Re(t) && t.key === "Enter";
}
function Es(t) {
  return Re(t) && (t.key === "Enter" || t.key === " ");
}
function Ss(t) {
  return t instanceof Node;
}
function Le(t, e, n) {
  if (t)
    if (!n && n !== "" && n !== 0) t.removeAttribute(e);
    else {
      const s = n === !0 ? "" : n + "";
      t.getAttribute(e) !== s && t.setAttribute(e, s);
    }
  else return;
}
function He(t, e, n) {
  if (t)
    !n && n !== 0 ? t.style.removeProperty(e) : t.style.setProperty(e, n + "");
  else return;
}
function Gt(t, e) {
  const n = _e(t, null, e),
    s = we.bind(n);
  return (s[I] = !0), (s.set = on.bind(n)), s;
}
function Ts(t) {
  return Zt(t) && I in t;
}
function pn(t, e) {
  const n = _e(e?.initial, t, e),
    s = we.bind(n);
  return (s[I] = !0), s;
}
function Os(t, e) {
  const n = _e(
    null,
    function () {
      let i = t();
      return Zt(i) && At(i), null;
    },
    void 0
  );
  return (n.$e = !0), cn(n), ht.bind(n, !0);
}
function ks(t) {
  return Ts(t) && "set" in t;
}
const Jt = Os;
function Ns(t) {
  return { id: Symbol(), provide: t };
}
function $n(t, e, n = ye()) {
  const s = !Xt(e);
  us(t.id, s ? e : t.provide?.(), n);
}
function gn(t) {
  return sn(t.id);
}
function Rs(t) {
  return !Xt(sn(t.id));
}
const _t = Symbol(0),
  Ct = Symbol(0),
  mn = Symbol(0),
  Pe = {};
class Ls {
  $ts__events;
  $ts__vars;
  [mn] = null;
  $el = Gt(null);
  el = null;
  scope = null;
  attachScope = null;
  connectScope = null;
  component = null;
  destroyed = !1;
  props = Pe;
  attrs = null;
  styles = null;
  state;
  $state;
  #t = [];
  #e = [];
  #n = [];
  #s = [];
  constructor(e, n, s) {
    (this.scope = n), s?.scope && s.scope.append(n);
    let i = e.state,
      r = e.props;
    if (
      (i &&
        ((this.$state = i.create()),
        (this.state = new Proxy(this.$state, {
          get: (o, l) => this.$state[l](),
        })),
        $n(i, this.$state)),
      r && ((this.props = Hs(r)), s?.props))
    )
      for (const o of Object.keys(s.props)) this.props[o]?.set(s.props[o]);
    At(this.destroy.bind(this));
  }
  setup() {
    B(() => {
      for (const e of this.#t) e();
    }, this.scope);
  }
  attach(e) {
    this.el ||
      ((this.el = e),
      this.$el.set(e),
      B(() => {
        (this.attachScope = Kt()),
          B(() => {
            for (const n of this.#e) n(this.el);
            this.#i(), this.#r();
          }, this.attachScope);
      }, this.scope),
      e.dispatchEvent(new Event("attached")));
  }
  detach() {
    this.attachScope?.dispose(),
      (this.attachScope = null),
      (this.connectScope = null),
      (this.el = null),
      this.$el.set(null);
  }
  connect() {
    !this.el ||
      !this.attachScope ||
      !this.#n.length ||
      B(() => {
        (this.connectScope = Kt()),
          B(() => {
            for (const e of this.#n) e(this.el);
          }, this.connectScope);
      }, this.attachScope);
  }
  disconnect() {
    this.connectScope?.dispose(), (this.connectScope = null);
  }
  destroy() {
    if (this.destroyed) return;
    (this.destroyed = !0),
      B(() => {
        for (const n of this.#s) n(this.el);
      }, this.scope);
    const e = this.el;
    this.detach(),
      this.scope.dispose(),
      (this.#t.length = 0),
      (this.#e.length = 0),
      (this.#n.length = 0),
      (this.#s.length = 0),
      (this.component = null),
      (this.attrs = null),
      (this.styles = null),
      (this.props = Pe),
      (this.scope = null),
      (this.state = Pe),
      (this.$state = null),
      e && delete e.$;
  }
  addHooks(e) {
    e.onSetup && this.#t.push(e.onSetup.bind(e)),
      e.onAttach && this.#e.push(e.onAttach.bind(e)),
      e.onConnect && this.#n.push(e.onConnect.bind(e)),
      e.onDestroy && this.#s.push(e.onDestroy.bind(e));
  }
  #i() {
    if (this.attrs)
      for (const e of Object.keys(this.attrs))
        Oe(this.attrs[e])
          ? Jt(this.#o.bind(this, e))
          : Le(this.el, e, this.attrs[e]);
  }
  #r() {
    if (this.styles)
      for (const e of Object.keys(this.styles))
        Oe(this.styles[e])
          ? Jt(this.#l.bind(this, e))
          : He(this.el, e, this.styles[e]);
  }
  #o(e) {
    Le(this.el, e, this.attrs[e].call(this.component));
  }
  #l(e) {
    He(this.el, e, this.styles[e].call(this.component));
  }
}
function Hs(t) {
  const e = {};
  for (const n of Object.keys(t)) {
    const s = t[n];
    e[n] = Gt(s, s);
  }
  return e;
}
let Et = { $$: null };
function Ps(t, e) {
  return ls(() => {
    Et.$$ = new Ls(t, ye(), e);
    const n = new t();
    return (Et.$$.component = n), (Et.$$ = null), n;
  });
}
class vn extends EventTarget {
  $$;
  get el() {
    return this.$$.el;
  }
  get $el() {
    return this.$$.$el();
  }
  get scope() {
    return this.$$.scope;
  }
  get attachScope() {
    return this.$$.attachScope;
  }
  get connectScope() {
    return this.$$.connectScope;
  }
  get $props() {
    return this.$$.props;
  }
  get $state() {
    return this.$$.$state;
  }
  get state() {
    return this.$$.state;
  }
  constructor() {
    super(), Et.$$ && this.attach(Et);
  }
  attach({ $$: e }) {
    return (this.$$ = e), e.addHooks(this), this;
  }
  addEventListener(e, n, s) {
    this.listen(e, n, s);
  }
  removeEventListener(e, n, s) {
    this.el?.removeEventListener(e, n, s);
  }
  setAttributes(e) {
    this.$$.attrs || (this.$$.attrs = {}), Object.assign(this.$$.attrs, e);
  }
  setStyles(e) {
    this.$$.styles || (this.$$.styles = {}), Object.assign(this.$$.styles, e);
  }
  setCSSVars(e) {
    this.setStyles(e);
  }
  createEvent(e, ...n) {
    return new Ne(e, n[0]);
  }
  dispatch(e, ...n) {
    if (!this.el) return !1;
    const s = e instanceof Event ? e : new Ne(e, n[0]);
    return (
      Object.defineProperty(s, "target", { get: () => this.$$.component }),
      nn(() => (this.$$[mn]?.(s), this.el.dispatchEvent(s)))
    );
  }
  dispatchEvent(e) {
    return this.dispatch(e);
  }
  listen(e, n, s) {
    return this.el ? dn(this.el, e, n, s) : Se;
  }
}
function Ms(t, e) {
  for (const n of t) n(e);
}
function yn(t) {
  return t.replace(/([a-z])([A-Z])/g, "$1-$2").toLowerCase();
}
function Fs(t) {
  return t.replace(/-./g, (e) => e[1].toUpperCase());
}
function Ds(t) {
  return t.charAt(0).toUpperCase() + t.slice(1);
}
const Me = (t) => (t === null ? "" : t + ""),
  Is = (t) => (t === null ? null : t + ""),
  Bs = (t) => (t === null ? 0 : Number(t)),
  bn = (t) => t !== null,
  Ws = () => null,
  Vs = (t) => (t === null ? [] : JSON.parse(t)),
  js = (t) => (t === null ? {} : JSON.parse(t));
function Us(t) {
  if (t === null) return Is;
  switch (typeof t) {
    case "undefined":
      return Me;
    case "string":
      return Me;
    case "boolean":
      return bn;
    case "number":
      return Bs;
    case "function":
      return Ws;
    case "object":
      return ke(t) ? Vs : js;
    default:
      return Me;
  }
}
const X = Symbol(0),
  wn = Symbol(0),
  et = Symbol(0),
  St = Symbol(0);
var z;
(function (t) {
  t[(t.Idle = 0)] = "Idle";
  const n = 1;
  t[(t.Pending = n)] = "Pending";
  const s = 2;
  t[(t.Ready = s)] = "Ready";
})(z || (z = {}));
function zs(t, e) {
  class n extends t {
    static attrs;
    static [X] = null;
    static get observedAttributes() {
      if (!this[X] && e.props) {
        const i = new Map();
        for (const r of Object.keys(e.props)) {
          let o = this.attrs?.[r],
            l = Te(o) ? o : o && o?.attr;
          l !== !1 &&
            (l || (l = yn(r)),
            i.set(l, {
              prop: r,
              converter: (o && !Te(o) && o?.converter) || Us(e.props[r]),
            }));
        }
        this[X] = i;
      }
      return this[X] ? Array.from(this[X].keys()) : [];
    }
    $;
    [et] = z.Idle;
    [St] = null;
    keepAlive = !1;
    forwardKeepAlive = !0;
    get scope() {
      return this.$.$$.scope;
    }
    get attachScope() {
      return this.$.$$.attachScope;
    }
    get connectScope() {
      return this.$.$$.connectScope;
    }
    get $props() {
      return this.$.$$.props;
    }
    get $state() {
      return this.$.$$.$state;
    }
    get state() {
      return this.$.state;
    }
    constructor(...i) {
      if (
        (super(...i),
        (this.$ = B(() => Ps(e), null)),
        this.$.$$.addHooks(this),
        e.props)
      ) {
        const r = this.$props,
          o = Object.getOwnPropertyDescriptors(this);
        for (const l of Object.keys(o))
          l in e.props && (r[l].set(this[l]), delete this[l]);
      }
    }
    attributeChangedCallback(i, r, o) {
      const l = this.constructor;
      if (!l[X]) {
        super.attributeChangedCallback?.(i, r, o);
        return;
      }
      const c = l[X].get(i);
      c && (this[c.prop] = c.converter(o));
    }
    connectedCallback() {
      const i = this.$?.$$;
      if (!i || i.destroyed) return;
      if (this[et] !== z.Ready) {
        Ys.call(this);
        return;
      }
      if (!this.isConnected) return;
      this.hasAttribute("keep-alive") && (this.keepAlive = !0),
        i.connect(),
        ke(this[St]) && Ms(this[St], this),
        (this[St] = null);
      const r = super.connectedCallback;
      r && B(() => r.call(this), this.connectScope);
    }
    disconnectedCallback() {
      const i = this.$?.$$;
      if (!i || i.destroyed) return;
      i.disconnect();
      const r = super.disconnectedCallback;
      r && r.call(this),
        !this.keepAlive &&
          !this.hasAttribute("keep-alive") &&
          setTimeout(() => {
            requestAnimationFrame(() => {
              this.isConnected || i.destroy();
            });
          }, 0);
    }
    [wn]() {
      const i = this.$.$$,
        r = this.constructor;
      if (i.destroyed) return;
      const o = r[X];
      if (o)
        for (const l of this.attributes) {
          let c = o.get(l.name);
          c &&
            c.converter &&
            i.props[c.prop].set(c.converter(this.getAttribute(l.name)));
        }
      i.setup(), i.attach(this), (this[et] = z.Ready), this.connectedCallback();
    }
    subscribe(i) {
      return this.$.subscribe(i);
    }
    destroy() {
      this.disconnectedCallback(), this.$.destroy();
    }
  }
  return qs(n, e), n;
}
function qs(t, e) {
  const n = t.prototype,
    s = e.prototype;
  if (e.props)
    for (const i of Object.keys(e.props))
      Object.defineProperty(n, i, {
        enumerable: !0,
        configurable: !0,
        get() {
          return this.$props[i]();
        },
        set(r) {
          this.$props[i].set(r);
        },
      });
  if (s[_t])
    for (const i of s[_t])
      Object.defineProperty(n, i, {
        enumerable: !0,
        configurable: !0,
        get() {
          return this.$[i];
        },
        set(r) {
          this.$[i] = r;
        },
      });
  if (s[Ct])
    for (const i of s[Ct])
      n[i] = function (...r) {
        return this.$[i](...r);
      };
}
function Ys() {
  if (this[et] !== z.Idle) return;
  this[et] = z.Pending;
  const t = Zs(this),
    e = t && window.customElements.get(t.localName),
    n = t && t[et] === z.Ready;
  if (t && (!e || !n)) {
    Ks.call(this, t);
    return;
  }
  An.call(this, t);
}
async function Ks(t) {
  await window.customElements.whenDefined(t.localName),
    t[et] !== z.Ready && (await new Promise((e) => (t[St] ??= []).push(e))),
    An.call(this, t);
}
function An(t) {
  if (this.isConnected) {
    if (t) {
      t.keepAlive &&
        t.forwardKeepAlive &&
        ((this.keepAlive = !0), this.setAttribute("keep-alive", ""));
      const e = this.$.$$.scope;
      e && t.$.$$.attachScope.append(e);
    }
    this[wn]();
  }
}
function Zs(t) {
  let e = t.parentNode,
    n = t.localName.split("-", 1)[0] + "-";
  for (; e; ) {
    if (e.nodeType === 1 && e.localName.startsWith(n)) return e;
    e = e.parentNode;
  }
  return null;
}
function Xs(t, e = !1) {
  (e || !window.customElements.get(t.tagName)) &&
    window.customElements.define(t.tagName, t);
}
class Gs extends vn {
  subscribe(e) {
    return B(() => Jt(() => e(this.state)), this.$$.scope);
  }
  destroy() {
    this.$$.destroy();
  }
}
function Js(t, e, n) {
  t[_t] || (t[_t] = new Set()), t[_t].add(e);
}
function Qs(t, e, n) {
  t[Ct] || (t[Ct] = new Set()), t[Ct].add(e);
}
class ti {
  id = Symbol(0);
  record;
  #t;
  constructor(e) {
    (this.record = e), (this.#t = Object.getOwnPropertyDescriptors(e));
  }
  create() {
    const e = {},
      n = new Proxy(e, { get: (s, i) => e[i]() });
    for (const s of Object.keys(this.record)) {
      const i = this.#t[s].get;
      e[s] = i ? pn(i.bind(n)) : Gt(this.record[s]);
    }
    return e;
  }
  reset(e, n) {
    for (const s of Object.keys(e))
      !this.#t[s].get && (!n || n(s)) && e[s].set(this.record[s]);
  }
}
function ei(t) {
  return gn(t);
}
function ni(t) {
  return t ? "true" : "false";
}
function si() {
  const t = new Set();
  return {
    add(...e) {
      for (const n of e) t.add(n);
    },
    empty() {
      for (const e of t) e();
      t.clear();
    },
  };
}
function ii(t) {
  return Object.keys(t);
}
function ri() {
  let t, e;
  return {
    promise: new Promise((s, i) => {
      (t = s), (e = i);
    }),
    resolve: t,
    reject: e,
  };
}
function oi(t) {
  return new Promise((e) => setTimeout(e, t));
}
function li(t) {
  let e = -1,
    n;
  function s(...i) {
    (n = i),
      !(e >= 0) &&
        (e = window.requestAnimationFrame(() => {
          t.apply(this, n), (e = -1), (n = void 0);
        }));
  }
  return s;
}
const ci =
  typeof window < "u"
    ? "requestIdleCallback" in window
      ? window.requestIdleCallback
      : (t) => window.setTimeout(t, 1)
    : Se;
function ai(t, e) {
  return new Promise((n) => {
    ci((s) => {
      t?.(s), n();
    }, e);
  });
}
var N = {
    fullscreenEnabled: 0,
    fullscreenElement: 1,
    requestFullscreen: 2,
    exitFullscreen: 3,
    fullscreenchange: 4,
    fullscreenerror: 5,
    fullscreen: 6,
  },
  xn = [
    "webkitFullscreenEnabled",
    "webkitFullscreenElement",
    "webkitRequestFullscreen",
    "webkitExitFullscreen",
    "webkitfullscreenchange",
    "webkitfullscreenerror",
    "-webkit-full-screen",
  ],
  _n = [
    "mozFullScreenEnabled",
    "mozFullScreenElement",
    "mozRequestFullScreen",
    "mozCancelFullScreen",
    "mozfullscreenchange",
    "mozfullscreenerror",
    "-moz-full-screen",
  ],
  Cn = [
    "msFullscreenEnabled",
    "msFullscreenElement",
    "msRequestFullscreen",
    "msExitFullscreen",
    "MSFullscreenChange",
    "MSFullscreenError",
    "-ms-fullscreen",
  ],
  E =
    typeof window < "u" && typeof window.document < "u" ? window.document : {},
  H =
    ("fullscreenEnabled" in E && Object.keys(N)) ||
    (xn[0] in E && xn) ||
    (_n[0] in E && _n) ||
    (Cn[0] in E && Cn) ||
    [],
  ui = {
    requestFullscreen: function (t) {
      return t[H[N.requestFullscreen]]();
    },
    requestFullscreenFunction: function (t) {
      return t[H[N.requestFullscreen]];
    },
    get exitFullscreen() {
      return E[H[N.exitFullscreen]].bind(E);
    },
    get fullscreenPseudoClass() {
      return ":" + H[N.fullscreen];
    },
    addEventListener: function (t, e, n) {
      return E.addEventListener(H[N[t]], e, n);
    },
    removeEventListener: function (t, e, n) {
      return E.removeEventListener(H[N[t]], e, n);
    },
    get fullscreenEnabled() {
      return !!E[H[N.fullscreenEnabled]];
    },
    set fullscreenEnabled(t) {},
    get fullscreenElement() {
      return E[H[N.fullscreenElement]];
    },
    set fullscreenElement(t) {},
    get onfullscreenchange() {
      return E[("on" + H[N.fullscreenchange]).toLowerCase()];
    },
    set onfullscreenchange(t) {
      return (E[("on" + H[N.fullscreenchange]).toLowerCase()] = t);
    },
    get onfullscreenerror() {
      return E[("on" + H[N.fullscreenerror]).toLowerCase()];
    },
    set onfullscreenerror(t) {
      return (E[("on" + H[N.fullscreenerror]).toLowerCase()] = t);
    },
  };
const Qt = Math.min,
  nt = Math.max,
  te = Math.round,
  ee = Math.floor,
  W = (t) => ({ x: t, y: t }),
  fi = { left: "right", right: "left", bottom: "top", top: "bottom" },
  hi = { start: "end", end: "start" };
function En(t, e, n) {
  return nt(t, Qt(e, n));
}
function Fe(t, e) {
  return typeof t == "function" ? t(e) : t;
}
function dt(t) {
  return t.split("-")[0];
}
function De(t) {
  return t.split("-")[1];
}
function Sn(t) {
  return t === "x" ? "y" : "x";
}
function Tn(t) {
  return t === "y" ? "height" : "width";
}
function Tt(t) {
  return ["top", "bottom"].includes(dt(t)) ? "y" : "x";
}
function On(t) {
  return Sn(Tt(t));
}
function di(t, e, n) {
  n === void 0 && (n = !1);
  const s = De(t),
    i = On(t),
    r = Tn(i);
  let o =
    i === "x"
      ? s === (n ? "end" : "start")
        ? "right"
        : "left"
      : s === "start"
      ? "bottom"
      : "top";
  return e.reference[r] > e.floating[r] && (o = ne(o)), [o, ne(o)];
}
function pi(t) {
  const e = ne(t);
  return [Ie(t), e, Ie(e)];
}
function Ie(t) {
  return t.replace(/start|end/g, (e) => hi[e]);
}
function $i(t, e, n) {
  const s = ["left", "right"],
    i = ["right", "left"],
    r = ["top", "bottom"],
    o = ["bottom", "top"];
  switch (t) {
    case "top":
    case "bottom":
      return n ? (e ? i : s) : e ? s : i;
    case "left":
    case "right":
      return e ? r : o;
    default:
      return [];
  }
}
function gi(t, e, n, s) {
  const i = De(t);
  let r = $i(dt(t), n === "start", s);
  return (
    i && ((r = r.map((o) => o + "-" + i)), e && (r = r.concat(r.map(Ie)))), r
  );
}
function ne(t) {
  return t.replace(/left|right|bottom|top/g, (e) => fi[e]);
}
function mi(t) {
  return { top: 0, right: 0, bottom: 0, left: 0, ...t };
}
function vi(t) {
  return typeof t != "number"
    ? mi(t)
    : { top: t, right: t, bottom: t, left: t };
}
function se(t) {
  const { x: e, y: n, width: s, height: i } = t;
  return {
    width: s,
    height: i,
    top: n,
    left: e,
    right: e + s,
    bottom: n + i,
    x: e,
    y: n,
  };
}
function kn(t, e, n) {
  let { reference: s, floating: i } = t;
  const r = Tt(e),
    o = On(e),
    l = Tn(o),
    c = dt(e),
    a = r === "y",
    u = s.x + s.width / 2 - i.width / 2,
    f = s.y + s.height / 2 - i.height / 2,
    d = s[l] / 2 - i[l] / 2;
  let h;
  switch (c) {
    case "top":
      h = { x: u, y: s.y - i.height };
      break;
    case "bottom":
      h = { x: u, y: s.y + s.height };
      break;
    case "right":
      h = { x: s.x + s.width, y: f };
      break;
    case "left":
      h = { x: s.x - i.width, y: f };
      break;
    default:
      h = { x: s.x, y: s.y };
  }
  switch (De(e)) {
    case "start":
      h[o] -= d * (n && a ? -1 : 1);
      break;
    case "end":
      h[o] += d * (n && a ? -1 : 1);
      break;
  }
  return h;
}
const yi = async (t, e, n) => {
  const {
      placement: s = "bottom",
      strategy: i = "absolute",
      middleware: r = [],
      platform: o,
    } = n,
    l = r.filter(Boolean),
    c = await (o.isRTL == null ? void 0 : o.isRTL(e));
  let a = await o.getElementRects({ reference: t, floating: e, strategy: i }),
    { x: u, y: f } = kn(a, s, c),
    d = s,
    h = {},
    p = 0;
  for (let $ = 0; $ < l.length; $++) {
    const { name: v, fn: g } = l[$],
      {
        x: y,
        y: b,
        data: x,
        reset: w,
      } = await g({
        x: u,
        y: f,
        initialPlacement: s,
        placement: d,
        strategy: i,
        middlewareData: h,
        rects: a,
        platform: o,
        elements: { reference: t, floating: e },
      });
    (u = y ?? u),
      (f = b ?? f),
      (h = { ...h, [v]: { ...h[v], ...x } }),
      w &&
        p <= 50 &&
        (p++,
        typeof w == "object" &&
          (w.placement && (d = w.placement),
          w.rects &&
            (a =
              w.rects === !0
                ? await o.getElementRects({
                    reference: t,
                    floating: e,
                    strategy: i,
                  })
                : w.rects),
          ({ x: u, y: f } = kn(a, d, c))),
        ($ = -1));
  }
  return { x: u, y: f, placement: d, strategy: i, middlewareData: h };
};
async function Nn(t, e) {
  var n;
  e === void 0 && (e = {});
  const { x: s, y: i, platform: r, rects: o, elements: l, strategy: c } = t,
    {
      boundary: a = "clippingAncestors",
      rootBoundary: u = "viewport",
      elementContext: f = "floating",
      altBoundary: d = !1,
      padding: h = 0,
    } = Fe(e, t),
    p = vi(h),
    v = l[d ? (f === "floating" ? "reference" : "floating") : f],
    g = se(
      await r.getClippingRect({
        element:
          (n = await (r.isElement == null ? void 0 : r.isElement(v))) == null ||
          n
            ? v
            : v.contextElement ||
              (await (r.getDocumentElement == null
                ? void 0
                : r.getDocumentElement(l.floating))),
        boundary: a,
        rootBoundary: u,
        strategy: c,
      })
    ),
    y =
      f === "floating"
        ? { x: s, y: i, width: o.floating.width, height: o.floating.height }
        : o.reference,
    b = await (r.getOffsetParent == null
      ? void 0
      : r.getOffsetParent(l.floating)),
    x = (await (r.isElement == null ? void 0 : r.isElement(b)))
      ? (await (r.getScale == null ? void 0 : r.getScale(b))) || { x: 1, y: 1 }
      : { x: 1, y: 1 },
    w = se(
      r.convertOffsetParentRelativeRectToViewportRelativeRect
        ? await r.convertOffsetParentRelativeRectToViewportRelativeRect({
            elements: l,
            rect: y,
            offsetParent: b,
            strategy: c,
          })
        : y
    );
  return {
    top: (g.top - w.top + p.top) / x.y,
    bottom: (w.bottom - g.bottom + p.bottom) / x.y,
    left: (g.left - w.left + p.left) / x.x,
    right: (w.right - g.right + p.right) / x.x,
  };
}
const bi = function (t) {
    return (
      t === void 0 && (t = {}),
      {
        name: "flip",
        options: t,
        async fn(e) {
          var n, s;
          const {
              placement: i,
              middlewareData: r,
              rects: o,
              initialPlacement: l,
              platform: c,
              elements: a,
            } = e,
            {
              mainAxis: u = !0,
              crossAxis: f = !0,
              fallbackPlacements: d,
              fallbackStrategy: h = "bestFit",
              fallbackAxisSideDirection: p = "none",
              flipAlignment: $ = !0,
              ...v
            } = Fe(t, e);
          if ((n = r.arrow) != null && n.alignmentOffset) return {};
          const g = dt(i),
            y = Tt(l),
            b = dt(l) === l,
            x = await (c.isRTL == null ? void 0 : c.isRTL(a.floating)),
            w = d || (b || !$ ? [ne(l)] : pi(l)),
            U = p !== "none";
          !d && U && w.push(...gi(l, $, p, x));
          const D = [l, ...w],
            q = await Nn(e, v),
            Q = [];
          let Y = ((s = r.flip) == null ? void 0 : s.overflows) || [];
          if ((u && Q.push(q[g]), f)) {
            const _ = di(i, o, x);
            Q.push(q[_[0]], q[_[1]]);
          }
          if (
            ((Y = [...Y, { placement: i, overflows: Q }]),
            !Q.every((_) => _ <= 0))
          ) {
            var bt, wt;
            const _ = (((bt = r.flip) == null ? void 0 : bt.index) || 0) + 1,
              lt = D[_];
            if (lt)
              return {
                data: { index: _, overflows: Y },
                reset: { placement: lt },
              };
            let S =
              (wt = Y.filter((m) => m.overflows[0] <= 0).sort(
                (m, T) => m.overflows[1] - T.overflows[1]
              )[0]) == null
                ? void 0
                : wt.placement;
            if (!S)
              switch (h) {
                case "bestFit": {
                  var C;
                  const m =
                    (C = Y.filter((T) => {
                      if (U) {
                        const O = Tt(T.placement);
                        return O === y || O === "y";
                      }
                      return !0;
                    })
                      .map((T) => [
                        T.placement,
                        T.overflows
                          .filter((O) => O > 0)
                          .reduce((O, ct) => O + ct, 0),
                      ])
                      .sort((T, O) => T[1] - O[1])[0]) == null
                      ? void 0
                      : C[0];
                  m && (S = m);
                  break;
                }
                case "initialPlacement":
                  S = l;
                  break;
              }
            if (i !== S) return { reset: { placement: S } };
          }
          return {};
        },
      }
    );
  },
  wi = function (t) {
    return (
      t === void 0 && (t = {}),
      {
        name: "shift",
        options: t,
        async fn(e) {
          const { x: n, y: s, placement: i } = e,
            {
              mainAxis: r = !0,
              crossAxis: o = !1,
              limiter: l = {
                fn: (v) => {
                  let { x: g, y } = v;
                  return { x: g, y };
                },
              },
              ...c
            } = Fe(t, e),
            a = { x: n, y: s },
            u = await Nn(e, c),
            f = Tt(dt(i)),
            d = Sn(f);
          let h = a[d],
            p = a[f];
          if (r) {
            const v = d === "y" ? "top" : "left",
              g = d === "y" ? "bottom" : "right",
              y = h + u[v],
              b = h - u[g];
            h = En(y, h, b);
          }
          if (o) {
            const v = f === "y" ? "top" : "left",
              g = f === "y" ? "bottom" : "right",
              y = p + u[v],
              b = p - u[g];
            p = En(y, p, b);
          }
          const $ = l.fn({ ...e, [d]: h, [f]: p });
          return {
            ...$,
            data: { x: $.x - n, y: $.y - s, enabled: { [d]: r, [f]: o } },
          };
        },
      }
    );
  };
function ie() {
  return typeof window < "u";
}
function pt(t) {
  return Rn(t) ? (t.nodeName || "").toLowerCase() : "#document";
}
function R(t) {
  var e;
  return (
    (t == null || (e = t.ownerDocument) == null ? void 0 : e.defaultView) ||
    window
  );
}
function V(t) {
  var e;
  return (e = (Rn(t) ? t.ownerDocument : t.document) || window.document) == null
    ? void 0
    : e.documentElement;
}
function Rn(t) {
  return ie() ? t instanceof Node || t instanceof R(t).Node : !1;
}
function M(t) {
  return ie() ? t instanceof Element || t instanceof R(t).Element : !1;
}
function j(t) {
  return ie() ? t instanceof HTMLElement || t instanceof R(t).HTMLElement : !1;
}
function Ln(t) {
  return !ie() || typeof ShadowRoot > "u"
    ? !1
    : t instanceof ShadowRoot || t instanceof R(t).ShadowRoot;
}
function Ot(t) {
  const { overflow: e, overflowX: n, overflowY: s, display: i } = F(t);
  return (
    /auto|scroll|overlay|hidden|clip/.test(e + s + n) &&
    !["inline", "contents"].includes(i)
  );
}
function Ai(t) {
  return ["table", "td", "th"].includes(pt(t));
}
function re(t) {
  return [":popover-open", ":modal"].some((e) => {
    try {
      return t.matches(e);
    } catch {
      return !1;
    }
  });
}
function Be(t) {
  const e = We(),
    n = M(t) ? F(t) : t;
  return (
    ["transform", "translate", "scale", "rotate", "perspective"].some((s) =>
      n[s] ? n[s] !== "none" : !1
    ) ||
    (n.containerType ? n.containerType !== "normal" : !1) ||
    (!e && (n.backdropFilter ? n.backdropFilter !== "none" : !1)) ||
    (!e && (n.filter ? n.filter !== "none" : !1)) ||
    ["transform", "translate", "scale", "rotate", "perspective", "filter"].some(
      (s) => (n.willChange || "").includes(s)
    ) ||
    ["paint", "layout", "strict", "content"].some((s) =>
      (n.contain || "").includes(s)
    )
  );
}
function xi(t) {
  let e = G(t);
  for (; j(e) && !$t(e); ) {
    if (Be(e)) return e;
    if (re(e)) return null;
    e = G(e);
  }
  return null;
}
function We() {
  return typeof CSS > "u" || !CSS.supports
    ? !1
    : CSS.supports("-webkit-backdrop-filter", "none");
}
function $t(t) {
  return ["html", "body", "#document"].includes(pt(t));
}
function F(t) {
  return R(t).getComputedStyle(t);
}
function oe(t) {
  return M(t)
    ? { scrollLeft: t.scrollLeft, scrollTop: t.scrollTop }
    : { scrollLeft: t.scrollX, scrollTop: t.scrollY };
}
function G(t) {
  if (pt(t) === "html") return t;
  const e = t.assignedSlot || t.parentNode || (Ln(t) && t.host) || V(t);
  return Ln(e) ? e.host : e;
}
function Hn(t) {
  const e = G(t);
  return $t(e)
    ? t.ownerDocument
      ? t.ownerDocument.body
      : t.body
    : j(e) && Ot(e)
    ? e
    : Hn(e);
}
function kt(t, e, n) {
  var s;
  e === void 0 && (e = []), n === void 0 && (n = !0);
  const i = Hn(t),
    r = i === ((s = t.ownerDocument) == null ? void 0 : s.body),
    o = R(i);
  if (r) {
    const l = Ve(o);
    return e.concat(
      o,
      o.visualViewport || [],
      Ot(i) ? i : [],
      l && n ? kt(l) : []
    );
  }
  return e.concat(i, kt(i, [], n));
}
function Ve(t) {
  return t.parent && Object.getPrototypeOf(t.parent) ? t.frameElement : null;
}
function Pn(t) {
  const e = F(t);
  let n = parseFloat(e.width) || 0,
    s = parseFloat(e.height) || 0;
  const i = j(t),
    r = i ? t.offsetWidth : n,
    o = i ? t.offsetHeight : s,
    l = te(n) !== r || te(s) !== o;
  return l && ((n = r), (s = o)), { width: n, height: s, $: l };
}
function je(t) {
  return M(t) ? t : t.contextElement;
}
function gt(t) {
  const e = je(t);
  if (!j(e)) return W(1);
  const n = e.getBoundingClientRect(),
    { width: s, height: i, $: r } = Pn(e);
  let o = (r ? te(n.width) : n.width) / s,
    l = (r ? te(n.height) : n.height) / i;
  return (
    (!o || !Number.isFinite(o)) && (o = 1),
    (!l || !Number.isFinite(l)) && (l = 1),
    { x: o, y: l }
  );
}
const _i = W(0);
function Mn(t) {
  const e = R(t);
  return !We() || !e.visualViewport
    ? _i
    : { x: e.visualViewport.offsetLeft, y: e.visualViewport.offsetTop };
}
function Ci(t, e, n) {
  return e === void 0 && (e = !1), !n || (e && n !== R(t)) ? !1 : e;
}
function st(t, e, n, s) {
  e === void 0 && (e = !1), n === void 0 && (n = !1);
  const i = t.getBoundingClientRect(),
    r = je(t);
  let o = W(1);
  e && (s ? M(s) && (o = gt(s)) : (o = gt(t)));
  const l = Ci(r, n, s) ? Mn(r) : W(0);
  let c = (i.left + l.x) / o.x,
    a = (i.top + l.y) / o.y,
    u = i.width / o.x,
    f = i.height / o.y;
  if (r) {
    const d = R(r),
      h = s && M(s) ? R(s) : s;
    let p = d,
      $ = Ve(p);
    for (; $ && s && h !== p; ) {
      const v = gt($),
        g = $.getBoundingClientRect(),
        y = F($),
        b = g.left + ($.clientLeft + parseFloat(y.paddingLeft)) * v.x,
        x = g.top + ($.clientTop + parseFloat(y.paddingTop)) * v.y;
      (c *= v.x),
        (a *= v.y),
        (u *= v.x),
        (f *= v.y),
        (c += b),
        (a += x),
        (p = R($)),
        ($ = Ve(p));
    }
  }
  return se({ width: u, height: f, x: c, y: a });
}
function Ue(t, e) {
  const n = oe(t).scrollLeft;
  return e ? e.left + n : st(V(t)).left + n;
}
function Fn(t, e, n) {
  n === void 0 && (n = !1);
  const s = t.getBoundingClientRect(),
    i = s.left + e.scrollLeft - (n ? 0 : Ue(t, s)),
    r = s.top + e.scrollTop;
  return { x: i, y: r };
}
function Ei(t) {
  let { elements: e, rect: n, offsetParent: s, strategy: i } = t;
  const r = i === "fixed",
    o = V(s),
    l = e ? re(e.floating) : !1;
  if (s === o || (l && r)) return n;
  let c = { scrollLeft: 0, scrollTop: 0 },
    a = W(1);
  const u = W(0),
    f = j(s);
  if ((f || (!f && !r)) && ((pt(s) !== "body" || Ot(o)) && (c = oe(s)), j(s))) {
    const h = st(s);
    (a = gt(s)), (u.x = h.x + s.clientLeft), (u.y = h.y + s.clientTop);
  }
  const d = o && !f && !r ? Fn(o, c, !0) : W(0);
  return {
    width: n.width * a.x,
    height: n.height * a.y,
    x: n.x * a.x - c.scrollLeft * a.x + u.x + d.x,
    y: n.y * a.y - c.scrollTop * a.y + u.y + d.y,
  };
}
function Si(t) {
  return Array.from(t.getClientRects());
}
function Ti(t) {
  const e = V(t),
    n = oe(t),
    s = t.ownerDocument.body,
    i = nt(e.scrollWidth, e.clientWidth, s.scrollWidth, s.clientWidth),
    r = nt(e.scrollHeight, e.clientHeight, s.scrollHeight, s.clientHeight);
  let o = -n.scrollLeft + Ue(t);
  const l = -n.scrollTop;
  return (
    F(s).direction === "rtl" && (o += nt(e.clientWidth, s.clientWidth) - i),
    { width: i, height: r, x: o, y: l }
  );
}
function Oi(t, e) {
  const n = R(t),
    s = V(t),
    i = n.visualViewport;
  let r = s.clientWidth,
    o = s.clientHeight,
    l = 0,
    c = 0;
  if (i) {
    (r = i.width), (o = i.height);
    const a = We();
    (!a || (a && e === "fixed")) && ((l = i.offsetLeft), (c = i.offsetTop));
  }
  return { width: r, height: o, x: l, y: c };
}
function ki(t, e) {
  const n = st(t, !0, e === "fixed"),
    s = n.top + t.clientTop,
    i = n.left + t.clientLeft,
    r = j(t) ? gt(t) : W(1),
    o = t.clientWidth * r.x,
    l = t.clientHeight * r.y,
    c = i * r.x,
    a = s * r.y;
  return { width: o, height: l, x: c, y: a };
}
function Dn(t, e, n) {
  let s;
  if (e === "viewport") s = Oi(t, n);
  else if (e === "document") s = Ti(V(t));
  else if (M(e)) s = ki(e, n);
  else {
    const i = Mn(t);
    s = { x: e.x - i.x, y: e.y - i.y, width: e.width, height: e.height };
  }
  return se(s);
}
function In(t, e) {
  const n = G(t);
  return n === e || !M(n) || $t(n) ? !1 : F(n).position === "fixed" || In(n, e);
}
function Ni(t, e) {
  const n = e.get(t);
  if (n) return n;
  let s = kt(t, [], !1).filter((l) => M(l) && pt(l) !== "body"),
    i = null;
  const r = F(t).position === "fixed";
  let o = r ? G(t) : t;
  for (; M(o) && !$t(o); ) {
    const l = F(o),
      c = Be(o);
    !c && l.position === "fixed" && (i = null),
      (
        r
          ? !c && !i
          : (!c &&
              l.position === "static" &&
              !!i &&
              ["absolute", "fixed"].includes(i.position)) ||
            (Ot(o) && !c && In(t, o))
      )
        ? (s = s.filter((u) => u !== o))
        : (i = l),
      (o = G(o));
  }
  return e.set(t, s), s;
}
function Ri(t) {
  let { element: e, boundary: n, rootBoundary: s, strategy: i } = t;
  const o = [
      ...(n === "clippingAncestors"
        ? re(e)
          ? []
          : Ni(e, this._c)
        : [].concat(n)),
      s,
    ],
    l = o[0],
    c = o.reduce((a, u) => {
      const f = Dn(e, u, i);
      return (
        (a.top = nt(f.top, a.top)),
        (a.right = Qt(f.right, a.right)),
        (a.bottom = Qt(f.bottom, a.bottom)),
        (a.left = nt(f.left, a.left)),
        a
      );
    }, Dn(e, l, i));
  return {
    width: c.right - c.left,
    height: c.bottom - c.top,
    x: c.left,
    y: c.top,
  };
}
function Li(t) {
  const { width: e, height: n } = Pn(t);
  return { width: e, height: n };
}
function Hi(t, e, n) {
  const s = j(e),
    i = V(e),
    r = n === "fixed",
    o = st(t, !0, r, e);
  let l = { scrollLeft: 0, scrollTop: 0 };
  const c = W(0);
  if (s || (!s && !r))
    if (((pt(e) !== "body" || Ot(i)) && (l = oe(e)), s)) {
      const d = st(e, !0, r, e);
      (c.x = d.x + e.clientLeft), (c.y = d.y + e.clientTop);
    } else i && (c.x = Ue(i));
  const a = i && !s && !r ? Fn(i, l) : W(0),
    u = o.left + l.scrollLeft - c.x - a.x,
    f = o.top + l.scrollTop - c.y - a.y;
  return { x: u, y: f, width: o.width, height: o.height };
}
function ze(t) {
  return F(t).position === "static";
}
function Bn(t, e) {
  if (!j(t) || F(t).position === "fixed") return null;
  if (e) return e(t);
  let n = t.offsetParent;
  return V(t) === n && (n = n.ownerDocument.body), n;
}
function Wn(t, e) {
  const n = R(t);
  if (re(t)) return n;
  if (!j(t)) {
    let i = G(t);
    for (; i && !$t(i); ) {
      if (M(i) && !ze(i)) return i;
      i = G(i);
    }
    return n;
  }
  let s = Bn(t, e);
  for (; s && Ai(s) && ze(s); ) s = Bn(s, e);
  return s && $t(s) && ze(s) && !Be(s) ? n : s || xi(t) || n;
}
const Pi = async function (t) {
  const e = this.getOffsetParent || Wn,
    n = this.getDimensions,
    s = await n(t.floating);
  return {
    reference: Hi(t.reference, await e(t.floating), t.strategy),
    floating: { x: 0, y: 0, width: s.width, height: s.height },
  };
};
function Mi(t) {
  return F(t).direction === "rtl";
}
const Fi = {
  convertOffsetParentRelativeRectToViewportRelativeRect: Ei,
  getDocumentElement: V,
  getClippingRect: Ri,
  getOffsetParent: Wn,
  getElementRects: Pi,
  getClientRects: Si,
  getDimensions: Li,
  getScale: gt,
  isElement: M,
  isRTL: Mi,
};
function Vn(t, e) {
  return (
    t.x === e.x && t.y === e.y && t.width === e.width && t.height === e.height
  );
}
function Di(t, e) {
  let n = null,
    s;
  const i = V(t);
  function r() {
    var l;
    clearTimeout(s), (l = n) == null || l.disconnect(), (n = null);
  }
  function o(l, c) {
    l === void 0 && (l = !1), c === void 0 && (c = 1), r();
    const a = t.getBoundingClientRect(),
      { left: u, top: f, width: d, height: h } = a;
    if ((l || e(), !d || !h)) return;
    const p = ee(f),
      $ = ee(i.clientWidth - (u + d)),
      v = ee(i.clientHeight - (f + h)),
      g = ee(u),
      b = {
        rootMargin: -p + "px " + -$ + "px " + -v + "px " + -g + "px",
        threshold: nt(0, Qt(1, c)) || 1,
      };
    let x = !0;
    function w(U) {
      const D = U[0].intersectionRatio;
      if (D !== c) {
        if (!x) return o();
        D
          ? o(!1, D)
          : (s = setTimeout(() => {
              o(!1, 1e-7);
            }, 1e3));
      }
      D === 1 && !Vn(a, t.getBoundingClientRect()) && o(), (x = !1);
    }
    try {
      n = new IntersectionObserver(w, { ...b, root: i.ownerDocument });
    } catch {
      n = new IntersectionObserver(w, b);
    }
    n.observe(t);
  }
  return o(!0), r;
}
function Ii(t, e, n, s) {
  s === void 0 && (s = {});
  const {
      ancestorScroll: i = !0,
      ancestorResize: r = !0,
      elementResize: o = typeof ResizeObserver == "function",
      layoutShift: l = typeof IntersectionObserver == "function",
      animationFrame: c = !1,
    } = s,
    a = je(t),
    u = i || r ? [...(a ? kt(a) : []), ...kt(e)] : [];
  u.forEach((g) => {
    i && g.addEventListener("scroll", n, { passive: !0 }),
      r && g.addEventListener("resize", n);
  });
  const f = a && l ? Di(a, n) : null;
  let d = -1,
    h = null;
  o &&
    ((h = new ResizeObserver((g) => {
      let [y] = g;
      y &&
        y.target === a &&
        h &&
        (h.unobserve(e),
        cancelAnimationFrame(d),
        (d = requestAnimationFrame(() => {
          var b;
          (b = h) == null || b.observe(e);
        }))),
        n();
    })),
    a && !c && h.observe(a),
    h.observe(e));
  let p,
    $ = c ? st(t) : null;
  c && v();
  function v() {
    const g = st(t);
    $ && !Vn($, g) && n(), ($ = g), (p = requestAnimationFrame(v));
  }
  return (
    n(),
    () => {
      var g;
      u.forEach((y) => {
        i && y.removeEventListener("scroll", n),
          r && y.removeEventListener("resize", n);
      }),
        f?.(),
        (g = h) == null || g.disconnect(),
        (h = null),
        c && cancelAnimationFrame(p);
    }
  );
}
const Bi = wi,
  Wi = bi,
  Vi = (t, e, n) => {
    const s = new Map(),
      i = { platform: Fi, ...n },
      r = { ...i.platform, _c: s };
    return yi(t, e, { ...i, platform: r });
  };
var ji = Ui;
function Ui(t, e, n) {
  var s = null,
    i = null,
    r = function () {
      s && (clearTimeout(s), (i = null), (s = null));
    },
    o = function () {
      var c = i;
      r(), c && c();
    },
    l = function () {
      if (!e) return t.apply(this, arguments);
      var c = this,
        a = arguments,
        u = n && !s;
      if (
        (r(),
        (i = function () {
          t.apply(c, a);
        }),
        (s = setTimeout(function () {
          if (((s = null), !u)) {
            var f = i;
            return (i = null), f();
          }
        }, e)),
        u)
      )
        return i();
    };
  return (l.cancel = r), (l.flush = o), l;
}
var zi = qi;
function qi(t, e, n) {
  var s = null,
    i = null,
    r = n && n.leading,
    o = n && n.trailing;
  r == null && (r = !0), o == null && (o = !r), r == !0 && (o = !1);
  var l = function () {
      s && (clearTimeout(s), (s = null));
    },
    c = function () {
      var u = i;
      l(), u && u();
    },
    a = function () {
      var u = r && !s,
        f = this,
        d = arguments;
      if (
        ((i = function () {
          return t.apply(f, d);
        }),
        s ||
          (s = setTimeout(function () {
            if (((s = null), o)) return i();
          }, e)),
        u)
      )
        return (u = !1), i();
    };
  return (a.cancel = l), (a.flush = c), a;
}
var qe;
const le = window,
  mt = le.trustedTypes,
  jn = mt ? mt.createPolicy("lit-html", { createHTML: (t) => t }) : void 0,
  Ye = "$lit$",
  J = `lit$${(Math.random() + "").slice(9)}$`,
  Un = "?" + J,
  Yi = `<${Un}>`,
  it = document,
  Nt = () => it.createComment(""),
  Rt = (t) => t === null || (typeof t != "object" && typeof t != "function"),
  zn = Array.isArray,
  Ki = (t) => zn(t) || typeof t?.[Symbol.iterator] == "function",
  Ke = `[ 	
\f\r]`,
  Lt = /<(?:(!--|\/[^a-zA-Z])|(\/?[a-zA-Z][^>\s]*)|(\/?$))/g,
  qn = /-->/g,
  Yn = />/g,
  rt = RegExp(
    `>|${Ke}(?:([^\\s"'>=/]+)(${Ke}*=${Ke}*(?:[^ 	
\f\r"'\`<>=]|("|')|))|$)`,
    "g"
  ),
  Kn = /'/g,
  Zn = /"/g,
  Xn = /^(?:script|style|textarea|title)$/i,
  Zi =
    (t) =>
    (e, ...n) => ({ _$litType$: t, strings: e, values: n }),
  Xi = Zi(1),
  vt = Symbol.for("lit-noChange"),
  A = Symbol.for("lit-nothing"),
  Gn = new WeakMap(),
  ot = it.createTreeWalker(it, 129, null, !1);
function Jn(t, e) {
  if (!Array.isArray(t) || !t.hasOwnProperty("raw"))
    throw Error("invalid template strings array");
  return jn !== void 0 ? jn.createHTML(e) : e;
}
const Gi = (t, e) => {
  const n = t.length - 1,
    s = [];
  let i,
    r = e === 2 ? "<svg>" : "",
    o = Lt;
  for (let l = 0; l < n; l++) {
    const c = t[l];
    let a,
      u,
      f = -1,
      d = 0;
    for (; d < c.length && ((o.lastIndex = d), (u = o.exec(c)), u !== null); )
      (d = o.lastIndex),
        o === Lt
          ? u[1] === "!--"
            ? (o = qn)
            : u[1] !== void 0
            ? (o = Yn)
            : u[2] !== void 0
            ? (Xn.test(u[2]) && (i = RegExp("</" + u[2], "g")), (o = rt))
            : u[3] !== void 0 && (o = rt)
          : o === rt
          ? u[0] === ">"
            ? ((o = i ?? Lt), (f = -1))
            : u[1] === void 0
            ? (f = -2)
            : ((f = o.lastIndex - u[2].length),
              (a = u[1]),
              (o = u[3] === void 0 ? rt : u[3] === '"' ? Zn : Kn))
          : o === Zn || o === Kn
          ? (o = rt)
          : o === qn || o === Yn
          ? (o = Lt)
          : ((o = rt), (i = void 0));
    const h = o === rt && t[l + 1].startsWith("/>") ? " " : "";
    r +=
      o === Lt
        ? c + Yi
        : f >= 0
        ? (s.push(a), c.slice(0, f) + Ye + c.slice(f) + J + h)
        : c + J + (f === -2 ? (s.push(void 0), l) : h);
  }
  return [Jn(t, r + (t[n] || "<?>") + (e === 2 ? "</svg>" : "")), s];
};
class Pt {
  constructor({ strings: e, _$litType$: n }, s) {
    let i;
    this.parts = [];
    let r = 0,
      o = 0;
    const l = e.length - 1,
      c = this.parts,
      [a, u] = Gi(e, n);
    if (
      ((this.el = Pt.createElement(a, s)),
      (ot.currentNode = this.el.content),
      n === 2)
    ) {
      const f = this.el.content,
        d = f.firstChild;
      d.remove(), f.append(...d.childNodes);
    }
    for (; (i = ot.nextNode()) !== null && c.length < l; ) {
      if (i.nodeType === 1) {
        if (i.hasAttributes()) {
          const f = [];
          for (const d of i.getAttributeNames())
            if (d.endsWith(Ye) || d.startsWith(J)) {
              const h = u[o++];
              if ((f.push(d), h !== void 0)) {
                const p = i.getAttribute(h.toLowerCase() + Ye).split(J),
                  $ = /([.?@])?(.*)/.exec(h);
                c.push({
                  type: 1,
                  index: r,
                  name: $[2],
                  strings: p,
                  ctor:
                    $[1] === "."
                      ? Qi
                      : $[1] === "?"
                      ? er
                      : $[1] === "@"
                      ? nr
                      : ce,
                });
              } else c.push({ type: 6, index: r });
            }
          for (const d of f) i.removeAttribute(d);
        }
        if (Xn.test(i.tagName)) {
          const f = i.textContent.split(J),
            d = f.length - 1;
          if (d > 0) {
            i.textContent = mt ? mt.emptyScript : "";
            for (let h = 0; h < d; h++)
              i.append(f[h], Nt()),
                ot.nextNode(),
                c.push({ type: 2, index: ++r });
            i.append(f[d], Nt());
          }
        }
      } else if (i.nodeType === 8)
        if (i.data === Un) c.push({ type: 2, index: r });
        else {
          let f = -1;
          for (; (f = i.data.indexOf(J, f + 1)) !== -1; )
            c.push({ type: 7, index: r }), (f += J.length - 1);
        }
      r++;
    }
  }
  static createElement(e, n) {
    const s = it.createElement("template");
    return (s.innerHTML = e), s;
  }
}
function yt(t, e, n = t, s) {
  var i, r, o, l;
  if (e === vt) return e;
  let c =
    s !== void 0
      ? (i = n._$Co) === null || i === void 0
        ? void 0
        : i[s]
      : n._$Cl;
  const a = Rt(e) ? void 0 : e._$litDirective$;
  return (
    c?.constructor !== a &&
      ((r = c?._$AO) === null || r === void 0 || r.call(c, !1),
      a === void 0 ? (c = void 0) : ((c = new a(t)), c._$AT(t, n, s)),
      s !== void 0
        ? (((o = (l = n)._$Co) !== null && o !== void 0 ? o : (l._$Co = []))[
            s
          ] = c)
        : (n._$Cl = c)),
    c !== void 0 && (e = yt(t, c._$AS(t, e.values), c, s)),
    e
  );
}
class Ji {
  constructor(e, n) {
    (this._$AV = []), (this._$AN = void 0), (this._$AD = e), (this._$AM = n);
  }
  get parentNode() {
    return this._$AM.parentNode;
  }
  get _$AU() {
    return this._$AM._$AU;
  }
  u(e) {
    var n;
    const {
        el: { content: s },
        parts: i,
      } = this._$AD,
      r = ((n = e?.creationScope) !== null && n !== void 0 ? n : it).importNode(
        s,
        !0
      );
    ot.currentNode = r;
    let o = ot.nextNode(),
      l = 0,
      c = 0,
      a = i[0];
    for (; a !== void 0; ) {
      if (l === a.index) {
        let u;
        a.type === 2
          ? (u = new Mt(o, o.nextSibling, this, e))
          : a.type === 1
          ? (u = new a.ctor(o, a.name, a.strings, this, e))
          : a.type === 6 && (u = new sr(o, this, e)),
          this._$AV.push(u),
          (a = i[++c]);
      }
      l !== a?.index && ((o = ot.nextNode()), l++);
    }
    return (ot.currentNode = it), r;
  }
  v(e) {
    let n = 0;
    for (const s of this._$AV)
      s !== void 0 &&
        (s.strings !== void 0
          ? (s._$AI(e, s, n), (n += s.strings.length - 2))
          : s._$AI(e[n])),
        n++;
  }
}
class Mt {
  constructor(e, n, s, i) {
    var r;
    (this.type = 2),
      (this._$AH = A),
      (this._$AN = void 0),
      (this._$AA = e),
      (this._$AB = n),
      (this._$AM = s),
      (this.options = i),
      (this._$Cp = (r = i?.isConnected) === null || r === void 0 || r);
  }
  get _$AU() {
    var e, n;
    return (n = (e = this._$AM) === null || e === void 0 ? void 0 : e._$AU) !==
      null && n !== void 0
      ? n
      : this._$Cp;
  }
  get parentNode() {
    let e = this._$AA.parentNode;
    const n = this._$AM;
    return n !== void 0 && e?.nodeType === 11 && (e = n.parentNode), e;
  }
  get startNode() {
    return this._$AA;
  }
  get endNode() {
    return this._$AB;
  }
  _$AI(e, n = this) {
    (e = yt(this, e, n)),
      Rt(e)
        ? e === A || e == null || e === ""
          ? (this._$AH !== A && this._$AR(), (this._$AH = A))
          : e !== this._$AH && e !== vt && this._(e)
        : e._$litType$ !== void 0
        ? this.g(e)
        : e.nodeType !== void 0
        ? this.$(e)
        : Ki(e)
        ? this.T(e)
        : this._(e);
  }
  k(e) {
    return this._$AA.parentNode.insertBefore(e, this._$AB);
  }
  $(e) {
    this._$AH !== e && (this._$AR(), (this._$AH = this.k(e)));
  }
  _(e) {
    this._$AH !== A && Rt(this._$AH)
      ? (this._$AA.nextSibling.data = e)
      : this.$(it.createTextNode(e)),
      (this._$AH = e);
  }
  g(e) {
    var n;
    const { values: s, _$litType$: i } = e,
      r =
        typeof i == "number"
          ? this._$AC(e)
          : (i.el === void 0 &&
              (i.el = Pt.createElement(Jn(i.h, i.h[0]), this.options)),
            i);
    if (((n = this._$AH) === null || n === void 0 ? void 0 : n._$AD) === r)
      this._$AH.v(s);
    else {
      const o = new Ji(r, this),
        l = o.u(this.options);
      o.v(s), this.$(l), (this._$AH = o);
    }
  }
  _$AC(e) {
    let n = Gn.get(e.strings);
    return n === void 0 && Gn.set(e.strings, (n = new Pt(e))), n;
  }
  T(e) {
    zn(this._$AH) || ((this._$AH = []), this._$AR());
    const n = this._$AH;
    let s,
      i = 0;
    for (const r of e)
      i === n.length
        ? n.push((s = new Mt(this.k(Nt()), this.k(Nt()), this, this.options)))
        : (s = n[i]),
        s._$AI(r),
        i++;
    i < n.length && (this._$AR(s && s._$AB.nextSibling, i), (n.length = i));
  }
  _$AR(e = this._$AA.nextSibling, n) {
    var s;
    for (
      (s = this._$AP) === null || s === void 0 || s.call(this, !1, !0, n);
      e && e !== this._$AB;

    ) {
      const i = e.nextSibling;
      e.remove(), (e = i);
    }
  }
  setConnected(e) {
    var n;
    this._$AM === void 0 &&
      ((this._$Cp = e),
      (n = this._$AP) === null || n === void 0 || n.call(this, e));
  }
}
class ce {
  constructor(e, n, s, i, r) {
    (this.type = 1),
      (this._$AH = A),
      (this._$AN = void 0),
      (this.element = e),
      (this.name = n),
      (this._$AM = i),
      (this.options = r),
      s.length > 2 || s[0] !== "" || s[1] !== ""
        ? ((this._$AH = Array(s.length - 1).fill(new String())),
          (this.strings = s))
        : (this._$AH = A);
  }
  get tagName() {
    return this.element.tagName;
  }
  get _$AU() {
    return this._$AM._$AU;
  }
  _$AI(e, n = this, s, i) {
    const r = this.strings;
    let o = !1;
    if (r === void 0)
      (e = yt(this, e, n, 0)),
        (o = !Rt(e) || (e !== this._$AH && e !== vt)),
        o && (this._$AH = e);
    else {
      const l = e;
      let c, a;
      for (e = r[0], c = 0; c < r.length - 1; c++)
        (a = yt(this, l[s + c], n, c)),
          a === vt && (a = this._$AH[c]),
          o || (o = !Rt(a) || a !== this._$AH[c]),
          a === A ? (e = A) : e !== A && (e += (a ?? "") + r[c + 1]),
          (this._$AH[c] = a);
    }
    o && !i && this.j(e);
  }
  j(e) {
    e === A
      ? this.element.removeAttribute(this.name)
      : this.element.setAttribute(this.name, e ?? "");
  }
}
class Qi extends ce {
  constructor() {
    super(...arguments), (this.type = 3);
  }
  j(e) {
    this.element[this.name] = e === A ? void 0 : e;
  }
}
const tr = mt ? mt.emptyScript : "";
class er extends ce {
  constructor() {
    super(...arguments), (this.type = 4);
  }
  j(e) {
    e && e !== A
      ? this.element.setAttribute(this.name, tr)
      : this.element.removeAttribute(this.name);
  }
}
class nr extends ce {
  constructor(e, n, s, i, r) {
    super(e, n, s, i, r), (this.type = 5);
  }
  _$AI(e, n = this) {
    var s;
    if ((e = (s = yt(this, e, n, 0)) !== null && s !== void 0 ? s : A) === vt)
      return;
    const i = this._$AH,
      r =
        (e === A && i !== A) ||
        e.capture !== i.capture ||
        e.once !== i.once ||
        e.passive !== i.passive,
      o = e !== A && (i === A || r);
    r && this.element.removeEventListener(this.name, this, i),
      o && this.element.addEventListener(this.name, this, e),
      (this._$AH = e);
  }
  handleEvent(e) {
    var n, s;
    typeof this._$AH == "function"
      ? this._$AH.call(
          (s =
            (n = this.options) === null || n === void 0 ? void 0 : n.host) !==
            null && s !== void 0
            ? s
            : this.element,
          e
        )
      : this._$AH.handleEvent(e);
  }
}
class sr {
  constructor(e, n, s) {
    (this.element = e),
      (this.type = 6),
      (this._$AN = void 0),
      (this._$AM = n),
      (this.options = s);
  }
  get _$AU() {
    return this._$AM._$AU;
  }
  _$AI(e) {
    yt(this, e);
  }
}
const Qn = le.litHtmlPolyfillSupport;
Qn?.(Pt, Mt),
  ((qe = le.litHtmlVersions) !== null && qe !== void 0
    ? qe
    : (le.litHtmlVersions = [])
  ).push("2.8.0");
const ir = (t, e, n) => {
  var s, i;
  const r = (s = n?.renderBefore) !== null && s !== void 0 ? s : e;
  let o = r._$litPart$;
  if (o === void 0) {
    const l = (i = n?.renderBefore) !== null && i !== void 0 ? i : null;
    r._$litPart$ = o = new Mt(e.insertBefore(Nt(), l), l, void 0, n ?? {});
  }
  return o._$AI(t), o;
};
const rr = (t) => t.strings === void 0;
const Ze = { ATTRIBUTE: 1, CHILD: 2, BOOLEAN_ATTRIBUTE: 4 },
  Xe =
    (t) =>
    (...e) => ({ _$litDirective$: t, values: e });
class ts {
  constructor(e) {}
  get _$AU() {
    return this._$AM._$AU;
  }
  _$AT(e, n, s) {
    (this._$Ct = e), (this._$AM = n), (this._$Ci = s);
  }
  _$AS(e, n) {
    return this.update(e, n);
  }
  update(e, n) {
    return this.render(...n);
  }
}
const Ht = (t, e) => {
    var n, s;
    const i = t._$AN;
    if (i === void 0) return !1;
    for (const r of i)
      (s = (n = r)._$AO) === null || s === void 0 || s.call(n, e, !1), Ht(r, e);
    return !0;
  },
  ae = (t) => {
    let e, n;
    do {
      if ((e = t._$AM) === void 0) break;
      (n = e._$AN), n.delete(t), (t = e);
    } while (n?.size === 0);
  },
  es = (t) => {
    for (let e; (e = t._$AM); t = e) {
      let n = e._$AN;
      if (n === void 0) e._$AN = n = new Set();
      else if (n.has(t)) break;
      n.add(t), cr(e);
    }
  };
function or(t) {
  this._$AN !== void 0
    ? (ae(this), (this._$AM = t), es(this))
    : (this._$AM = t);
}
function lr(t, e = !1, n = 0) {
  const s = this._$AH,
    i = this._$AN;
  if (i !== void 0 && i.size !== 0)
    if (e)
      if (Array.isArray(s))
        for (let r = n; r < s.length; r++) Ht(s[r], !1), ae(s[r]);
      else s != null && (Ht(s, !1), ae(s));
    else Ht(this, t);
}
const cr = (t) => {
  var e, n, s, i;
  t.type == Ze.CHILD &&
    (((e = (s = t)._$AP) !== null && e !== void 0) || (s._$AP = lr),
    ((n = (i = t)._$AQ) !== null && n !== void 0) || (i._$AQ = or));
};
class ar extends ts {
  constructor() {
    super(...arguments), (this._$AN = void 0);
  }
  _$AT(e, n, s) {
    super._$AT(e, n, s), es(this), (this.isConnected = e._$AU);
  }
  _$AO(e, n = !0) {
    var s, i;
    e !== this.isConnected &&
      ((this.isConnected = e),
      e
        ? (s = this.reconnected) === null || s === void 0 || s.call(this)
        : (i = this.disconnected) === null || i === void 0 || i.call(this)),
      n && (Ht(this, e), ae(this));
  }
  setValue(e) {
    if (rr(this._$Ct)) this._$Ct._$AI(e, this);
    else {
      const n = [...this._$Ct._$AH];
      (n[this._$Ci] = e), this._$Ct._$AI(n, this, 0);
    }
  }
  disconnected() {}
  reconnected() {}
}
const ur = (t) => t ?? A;
let ue = class extends ts {
  constructor(e) {
    if ((super(e), (this.et = A), e.type !== Ze.CHILD))
      throw Error(
        this.constructor.directiveName + "() can only be used in child bindings"
      );
  }
  render(e) {
    if (e === A || e == null) return (this.ft = void 0), (this.et = e);
    if (e === vt) return e;
    if (typeof e != "string")
      throw Error(
        this.constructor.directiveName + "() called with a non-string value"
      );
    if (e === this.et) return this.ft;
    this.et = e;
    const n = [e];
    return (
      (n.raw = n),
      (this.ft = {
        _$litType$: this.constructor.resultType,
        strings: n,
        values: [],
      })
    );
  }
};
(ue.directiveName = "unsafeHTML"), (ue.resultType = 1);
const fr = Xe(ue);
let Ge = class extends ue {};
(Ge.directiveName = "unsafeSVG"), (Ge.resultType = 2);
const hr = Xe(Ge),
  ns = (t) => typeof t == "object" && t != null && t.nodeType === 1,
  ss = (t, e) => (!e || t !== "hidden") && t !== "visible" && t !== "clip",
  fe = (t, e) => {
    if (t.clientHeight < t.scrollHeight || t.clientWidth < t.scrollWidth) {
      const n = getComputedStyle(t, null);
      return (
        ss(n.overflowY, e) ||
        ss(n.overflowX, e) ||
        ((s) => {
          const i = ((r) => {
            if (!r.ownerDocument || !r.ownerDocument.defaultView) return null;
            try {
              return r.ownerDocument.defaultView.frameElement;
            } catch {
              return null;
            }
          })(s);
          return (
            !!i &&
            (i.clientHeight < s.scrollHeight || i.clientWidth < s.scrollWidth)
          );
        })(t)
      );
    }
    return !1;
  },
  he = (t, e, n, s, i, r, o, l) =>
    (r < t && o > e) || (r > t && o < e)
      ? 0
      : (r <= t && l <= n) || (o >= e && l >= n)
      ? r - t - s
      : (o > e && l < n) || (r < t && l > n)
      ? o - e + i
      : 0,
  dr = (t) => {
    const e = t.parentElement;
    return e ?? (t.getRootNode().host || null);
  },
  pr = (t, e) => {
    var n, s, i, r;
    if (typeof document > "u") return [];
    const {
        scrollMode: o,
        block: l,
        inline: c,
        boundary: a,
        skipOverflowHiddenElements: u,
      } = e,
      f = typeof a == "function" ? a : (S) => S !== a;
    if (!ns(t)) throw new TypeError("Invalid target");
    const d = document.scrollingElement || document.documentElement,
      h = [];
    let p = t;
    for (; ns(p) && f(p); ) {
      if (((p = dr(p)), p === d)) {
        h.push(p);
        break;
      }
      (p != null &&
        p === document.body &&
        fe(p) &&
        !fe(document.documentElement)) ||
        (p != null && fe(p, u) && h.push(p));
    }
    const $ =
        (s = (n = window.visualViewport) == null ? void 0 : n.width) != null
          ? s
          : innerWidth,
      v =
        (r = (i = window.visualViewport) == null ? void 0 : i.height) != null
          ? r
          : innerHeight,
      { scrollX: g, scrollY: y } = window,
      {
        height: b,
        width: x,
        top: w,
        right: U,
        bottom: D,
        left: q,
      } = t.getBoundingClientRect(),
      {
        top: Q,
        right: Y,
        bottom: bt,
        left: wt,
      } = ((S) => {
        const m = window.getComputedStyle(S);
        return {
          top: parseFloat(m.scrollMarginTop) || 0,
          right: parseFloat(m.scrollMarginRight) || 0,
          bottom: parseFloat(m.scrollMarginBottom) || 0,
          left: parseFloat(m.scrollMarginLeft) || 0,
        };
      })(t);
    let C =
        l === "start" || l === "nearest"
          ? w - Q
          : l === "end"
          ? D + bt
          : w + b / 2 - Q + bt,
      _ = c === "center" ? q + x / 2 - wt + Y : c === "end" ? U + Y : q - wt;
    const lt = [];
    for (let S = 0; S < h.length; S++) {
      const m = h[S],
        {
          height: T,
          width: O,
          top: ct,
          right: de,
          bottom: pe,
          left: Ft,
        } = m.getBoundingClientRect();
      if (
        o === "if-needed" &&
        w >= 0 &&
        q >= 0 &&
        D <= v &&
        U <= $ &&
        ((m === d && !fe(m)) || (w >= ct && D <= pe && q >= Ft && U <= de))
      )
        return lt;
      const Dt = getComputedStyle(m),
        It = parseInt(Dt.borderLeftWidth, 10),
        Bt = parseInt(Dt.borderTopWidth, 10),
        Wt = parseInt(Dt.borderRightWidth, 10),
        Vt = parseInt(Dt.borderBottomWidth, 10);
      let K = 0,
        Z = 0;
      const jt =
          "offsetWidth" in m ? m.offsetWidth - m.clientWidth - It - Wt : 0,
        Ut =
          "offsetHeight" in m ? m.offsetHeight - m.clientHeight - Bt - Vt : 0,
        $e =
          "offsetWidth" in m
            ? m.offsetWidth === 0
              ? 0
              : O / m.offsetWidth
            : 0,
        ge =
          "offsetHeight" in m
            ? m.offsetHeight === 0
              ? 0
              : T / m.offsetHeight
            : 0;
      if (d === m)
        (K =
          l === "start"
            ? C
            : l === "end"
            ? C - v
            : l === "nearest"
            ? he(y, y + v, v, Bt, Vt, y + C, y + C + b, b)
            : C - v / 2),
          (Z =
            c === "start"
              ? _
              : c === "center"
              ? _ - $ / 2
              : c === "end"
              ? _ - $
              : he(g, g + $, $, It, Wt, g + _, g + _ + x, x)),
          (K = Math.max(0, K + y)),
          (Z = Math.max(0, Z + g));
      else {
        (K =
          l === "start"
            ? C - ct - Bt
            : l === "end"
            ? C - pe + Vt + Ut
            : l === "nearest"
            ? he(ct, pe, T, Bt, Vt + Ut, C, C + b, b)
            : C - (ct + T / 2) + Ut / 2),
          (Z =
            c === "start"
              ? _ - Ft - It
              : c === "center"
              ? _ - (Ft + O / 2) + jt / 2
              : c === "end"
              ? _ - de + Wt + jt
              : he(Ft, de, O, It, Wt + jt, _, _ + x, x));
        const { scrollLeft: Je, scrollTop: Qe } = m;
        (K =
          ge === 0
            ? 0
            : Math.max(0, Math.min(Qe + K / ge, m.scrollHeight - T / ge + Ut))),
          (Z =
            $e === 0
              ? 0
              : Math.max(
                  0,
                  Math.min(Je + Z / $e, m.scrollWidth - O / $e + jt)
                )),
          (C += Qe - K),
          (_ += Je - Z);
      }
      lt.push({ el: m, top: K, left: Z });
    }
    return lt;
  };
var $r =
  '<path fill-rule="evenodd" clip-rule="evenodd" d="M6 7C5.63181 7 5.33333 7.29848 5.33333 7.66667V14.8667C5.33333 14.9403 5.39361 14.9999 5.46724 15.0009C10.8844 15.0719 15.2614 19.449 15.3325 24.8661C15.3334 24.9397 15.393 25 15.4667 25H26C26.3682 25 26.6667 24.7015 26.6667 24.3333V7.66667C26.6667 7.29848 26.3682 7 26 7H6ZM17.0119 22.2294C17.0263 22.29 17.0802 22.3333 17.1425 22.3333H23.3333C23.7015 22.3333 24 22.0349 24 21.6667V10.3333C24 9.96514 23.7015 9.66667 23.3333 9.66667H8.66667C8.29848 9.66667 8 9.96514 8 10.3333V13.1909C8 13.2531 8.04332 13.3071 8.10392 13.3214C12.5063 14.3618 15.9715 17.827 17.0119 22.2294Z" fill="currentColor"/> <path d="M13.2 25C13.2736 25 13.3334 24.9398 13.3322 24.8661C13.2615 20.5544 9.77889 17.0718 5.46718 17.0011C5.39356 16.9999 5.33333 17.0597 5.33333 17.1333V18.8667C5.33333 18.9403 5.39348 18.9999 5.4671 19.0015C8.67465 19.0716 11.2617 21.6587 11.3319 24.8662C11.3335 24.9399 11.393 25 11.4667 25H13.2Z" fill="currentColor"/> <path d="M5.33333 21.1333C5.33333 21.0597 5.39332 20.9998 5.46692 21.0022C7.57033 21.0712 9.26217 22.763 9.33114 24.8664C9.33356 24.94 9.27364 25 9.2 25H6C5.63181 25 5.33333 24.7015 5.33333 24.3333V21.1333Z" fill="currentColor"/>';
export {
  A as $,
  Bi as A,
  Re as B,
  Xt as C,
  Ne as D,
  As as E,
  gs as F,
  zi as G,
  ji as H,
  Gs as I,
  Js as J,
  Qs as K,
  $n as L,
  li as M,
  Ds as N,
  yn as O,
  pn as P,
  zs as Q,
  Se as R,
  ti as S,
  Xs as T,
  ni as U,
  vn as V,
  ks as W,
  si as X,
  Xe as Y,
  ar as Z,
  Ze as _,
  ke as a,
  ur as a0,
  ir as a1,
  hr as a2,
  Xi as a3,
  fr as a4,
  Rs as a5,
  pr as a6,
  Cs as a7,
  fn as a8,
  ei as a9,
  $s as aa,
  bn as ab,
  Fs as ac,
  ms as ad,
  ps as ae,
  Kt as af,
  oi as ag,
  ii as ah,
  $r as ai,
  Es as b,
  Ns as c,
  ws as d,
  Jt as e,
  ui as f,
  nn as g,
  ri as h,
  Te as i,
  Oe as j,
  Le as k,
  dn as l,
  B as m,
  ye as n,
  At as o,
  cs as p,
  Ss as q,
  He as r,
  Gt as s,
  as as t,
  gn as u,
  Ii as v,
  ai as w,
  _s as x,
  Vi as y,
  Wi as z,
};
