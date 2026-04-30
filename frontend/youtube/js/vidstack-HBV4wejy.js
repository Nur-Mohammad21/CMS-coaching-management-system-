const B = Symbol(0);
let Vt = !1,
  de = !1,
  H = null,
  ot = null,
  N = null,
  S = 0,
  lt = [],
  pe = {};
const ni = () => {},
  ct = 0,
  Xe = 1,
  yt = 2,
  zt = 3;
function ii() {
  (Vt = !0), queueMicrotask(Ke);
}
function Ke() {
  if (!lt.length) {
    Vt = !1;
    return;
  }
  de = !0;
  for (let t = 0; t < lt.length; t++) lt[t].$st !== ct && si(lt[t]);
  (lt = []), (Vt = !1), (de = !1);
}
function si(t) {
  let e = [t];
  for (; (t = t[B]); ) t.$e && t.$st !== ct && e.push(t);
  for (let n = e.length - 1; n >= 0; n--) we(e[n]);
}
function ri(t) {
  const e = Ut();
  return wt(e, t.length ? t.bind(null, ut.bind(e)) : t, null);
}
function oi(t) {
  return wt(H, t, null);
}
function Je(t) {
  return wt(null, t, null);
}
function li() {
  de || Ke();
}
function $e() {
  return H;
}
function I(t, e) {
  try {
    return wt(e, t, null);
  } catch (n) {
    ge(e, n);
    return;
  }
}
function Ze(t, e = H) {
  return e?.$cx[t];
}
function ci(t, e, n = H) {
  n && (n.$cx = { ...n.$cx, [t]: e });
}
function bt(t) {
  if (!t || !H) return t || ni;
  const e = H;
  return (
    e.$d
      ? Array.isArray(e.$d)
        ? e.$d.push(t)
        : (e.$d = [e.$d, t])
      : (e.$d = t),
    function () {
      e.$st !== zt &&
        (t.call(null),
        qt(e.$d)
          ? (e.$d = null)
          : Array.isArray(e.$d) && e.$d.splice(e.$d.indexOf(t), 1));
    }
  );
}
function ut(t = !0) {
  if (this.$st !== zt) {
    if (this.$h)
      if (Array.isArray(this.$h))
        for (let e = this.$h.length - 1; e >= 0; e--) ut.call(this.$h[e]);
      else ut.call(this.$h);
    if (t) {
      const e = this[B];
      e &&
        (Array.isArray(e.$h)
          ? e.$h.splice(e.$h.indexOf(this), 1)
          : (e.$h = null)),
        ui(this);
    }
  }
}
function ui(t) {
  (t.$st = zt),
    t.$d && Ge(t),
    t.$s && Yt(t, 0),
    (t[B] = null),
    (t.$s = null),
    (t.$o = null),
    (t.$h = null),
    (t.$cx = pe),
    (t.$eh = null);
}
function Ge(t) {
  try {
    if (Array.isArray(t.$d))
      for (let e = t.$d.length - 1; e >= 0; e--) {
        const n = t.$d[e];
        n.call(n);
      }
    else t.$d.call(t.$d);
    t.$d = null;
  } catch (e) {
    ge(t, e);
  }
}
function wt(t, e, n) {
  const i = H,
    s = ot;
  (H = t), (ot = n);
  try {
    return e.call(t);
  } finally {
    (H = i), (ot = s);
  }
}
function ge(t, e) {
  if (!t || !t.$eh) throw e;
  let n = 0,
    i = t.$eh.length,
    s = Qe(e);
  for (n = 0; n < i; n++)
    try {
      t.$eh[n](s);
      break;
    } catch (r) {
      s = Qe(r);
    }
  if (n === i) throw s;
}
function Qe(t) {
  return t instanceof Error ? t : Error(JSON.stringify(t));
}
function me() {
  return this.$st === zt
    ? this.$v
    : (ot &&
        !this.$e &&
        (!N && ot.$s && ot.$s[S] == this
          ? S++
          : N
          ? N.push(this)
          : (N = [this])),
      this.$c && we(this),
      this.$v);
}
function tn(t) {
  const e = qt(t) ? t(this.$v) : t;
  if (this.$ch(this.$v, e) && ((this.$v = e), this.$o))
    for (let n = 0; n < this.$o.length; n++) rn(this.$o[n], yt);
  return this.$v;
}
const ve = function () {
    (this[B] = null), (this.$h = null), H && H.append(this);
  },
  Z = ve.prototype;
(Z.$cx = pe),
  (Z.$eh = null),
  (Z.$c = null),
  (Z.$d = null),
  (Z.append = function (t) {
    (t[B] = this),
      this.$h
        ? Array.isArray(this.$h)
          ? this.$h.push(t)
          : (this.$h = [this.$h, t])
        : (this.$h = t),
      (t.$cx = t.$cx === pe ? this.$cx : { ...this.$cx, ...t.$cx }),
      this.$eh && (t.$eh = t.$eh ? [...t.$eh, ...this.$eh] : this.$eh);
  }),
  (Z.dispose = function () {
    ut.call(this);
  });
function Ut() {
  return new ve();
}
const en = function (e, n, i) {
    ve.call(this),
      (this.$st = n ? yt : ct),
      (this.$i = !1),
      (this.$e = !1),
      (this.$s = null),
      (this.$o = null),
      (this.$v = e),
      n && (this.$c = n),
      i && i.dirty && (this.$ch = i.dirty);
  },
  ye = en.prototype;
Object.setPrototypeOf(ye, Z), (ye.$ch = ai), (ye.call = me);
function be(t, e, n) {
  return new en(t, e, n);
}
function ai(t, e) {
  return t !== e;
}
function qt(t) {
  return typeof t == "function";
}
function we(t) {
  if (t.$st === Xe)
    for (let e = 0; e < t.$s.length && (we(t.$s[e]), t.$st !== yt); e++);
  t.$st === yt ? sn(t) : (t.$st = ct);
}
function nn(t) {
  t.$h && ut.call(t, !1), t.$d && Ge(t), (t.$eh = t[B] ? t[B].$eh : null);
}
function sn(t) {
  let e = N,
    n = S;
  (N = null), (S = 0);
  try {
    nn(t);
    const i = wt(t, t.$c, t);
    if (N) {
      if ((t.$s && Yt(t, S), t.$s && S > 0)) {
        t.$s.length = S + N.length;
        for (let r = 0; r < N.length; r++) t.$s[S + r] = N[r];
      } else t.$s = N;
      let s;
      for (let r = S; r < t.$s.length; r++)
        (s = t.$s[r]), s.$o ? s.$o.push(t) : (s.$o = [t]);
    } else t.$s && S < t.$s.length && (Yt(t, S), (t.$s.length = S));
    !t.$e && t.$i ? tn.call(t, i) : ((t.$v = i), (t.$i = !0));
  } catch (i) {
    ge(t, i), t.$st === yt && (nn(t), t.$s && Yt(t, 0));
    return;
  }
  (N = e), (S = n), (t.$st = ct);
}
function rn(t, e) {
  if (
    !(t.$st >= e) &&
    (t.$e && t.$st === ct && (lt.push(t), Vt || ii()), (t.$st = e), t.$o)
  )
    for (let n = 0; n < t.$o.length; n++) rn(t.$o[n], Xe);
}
function Yt(t, e) {
  let n, i;
  for (let s = e; s < t.$s.length; s++)
    (n = t.$s[s]),
      n.$o &&
        ((i = n.$o.indexOf(t)), (n.$o[i] = n.$o[n.$o.length - 1]), n.$o.pop());
}
function Ae(...t) {}
function on(t) {
  return t === null;
}
function Xt(t) {
  return typeof t > "u";
}
function fi(t) {
  return on(t) || Xt(t);
}
function hi(t) {
  return t?.constructor === Object;
}
function di(t) {
  return typeof t == "number" && !Number.isNaN(t);
}
function xe(t) {
  return typeof t == "string";
}
function pi(t) {
  return typeof t == "boolean";
}
function _e(t) {
  return typeof t == "function";
}
function Ee(t) {
  return Array.isArray(t);
}
var ln;
const $i = Event,
  cn = Symbol("DOM_EVENT");
class Ce extends $i {
  constructor(e, ...n) {
    super(e, n[0]),
      (this[ln] = !0),
      (this.triggers = new gi()),
      (this.detail = n[0]?.detail);
    const i = n[0]?.trigger;
    i && this.triggers.add(i);
  }
  get trigger() {
    return this.triggers.source;
  }
  get originEvent() {
    return this.triggers.origin;
  }
  get isOriginTrusted() {
    return this.triggers.origin?.isTrusted ?? !1;
  }
}
ln = cn;
class gi {
  constructor() {
    this.chain = [];
  }
  get source() {
    return this.chain[0];
  }
  get origin() {
    return this.chain[this.chain.length - 1];
  }
  add(e) {
    this.chain.push(e), mi(e) && this.chain.push(...e.triggers);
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
      const i = e(n);
      if (i) return [n, i];
    }
  }
  [Symbol.iterator]() {
    return this.chain.values();
  }
}
function mi(t) {
  return !!t?.[cn];
}
class vi extends EventTarget {
  addEventListener(e, n, i) {
    return super.addEventListener(e, n, i);
  }
  removeEventListener(e, n, i) {
    return super.removeEventListener(e, n, i);
  }
}
function un(t, e, n, i) {
  return t.addEventListener(e, n, i), bt(() => t.removeEventListener(e, n, i));
}
function yi(t) {
  return !!t?.type.startsWith("pointer");
}
function bi(t) {
  return !!t?.type.startsWith("touch");
}
function wi(t) {
  return /^(click|mouse)/.test(t?.type ?? "");
}
function Te(t) {
  return !!t?.type.startsWith("key");
}
function Ai(t) {
  return Te(t) && t.key === "Enter";
}
function xi(t) {
  return Te(t) && (t.key === "Enter" || t.key === " ");
}
function _i(t) {
  return t instanceof Node;
}
function Se(t, e, n) {
  if (t)
    if (!n && n !== "" && n !== 0) t.removeAttribute(e);
    else {
      const i = n === !0 ? "" : n + "";
      t.getAttribute(e) !== i && t.setAttribute(e, i);
    }
  else return;
}
function Oe(t, e, n) {
  if (t)
    !n && n !== 0 ? t.style.removeProperty(e) : t.style.setProperty(e, n + "");
  else return;
}
function Kt(t, e) {
  const n = be(t, null, e),
    i = me.bind(n);
  return (i[B] = !0), (i.set = tn.bind(n)), i;
}
function Ei(t) {
  return qt(t) && B in t;
}
function an(t, e) {
  const n = be(e?.initial, t, e),
    i = me.bind(n);
  return (i[B] = !0), i;
}
function Ci(t, e) {
  const n = be(
    null,
    function () {
      let s = t();
      return qt(s) && bt(s), null;
    },
    void 0
  );
  return (n.$e = !0), sn(n), ut.bind(n, !0);
}
function Ti(t) {
  return Ei(t) && "set" in t;
}
const Jt = Ci;
function Si(t) {
  return { id: Symbol(), provide: t };
}
function fn(t, e, n = $e()) {
  const i = !Xt(e);
  ci(t.id, i ? e : t.provide?.(), n);
}
function hn(t) {
  return Ze(t.id);
}
function Oi(t) {
  return !Xt(Ze(t.id));
}
const At = Symbol(0),
  xt = Symbol(0),
  dn = Symbol(0);
var pn;
const ke = {};
class ki {
  constructor(e, n, i) {
    (this[pn] = null),
      (this.$el = Kt(null)),
      (this.a = null),
      (this.d = null),
      (this.f = null),
      (this.g = null),
      (this.e = null),
      (this.o = !1),
      (this.i = ke),
      (this.b = null),
      (this.c = null),
      (this.l = []),
      (this.m = []),
      (this.j = []),
      (this.n = []),
      (this.d = n),
      i?.scope && i.scope.append(n);
    let s = e.state,
      r = e.props;
    if (
      (s &&
        ((this.h = s.create()),
        (this.k = new Proxy(this.h, { get: (o, u) => this.h[u]() })),
        fn(s, this.h)),
      r && ((this.i = Ni(r)), i?.props))
    )
      for (const o of Object.keys(i.props)) this.i[o]?.set(i.props[o]);
    bt(this.p.bind(this));
  }
  w() {
    I(() => {
      for (const e of this.l) e();
    }, this.d);
  }
  x(e) {
    this.a ||
      ((this.a = e),
      this.$el.set(e),
      I(() => {
        (this.f = Ut()),
          I(() => {
            for (const n of this.m) n(this.a);
            this.q(), this.r();
          }, this.f);
      }, this.d),
      e.dispatchEvent(new Event("attached")));
  }
  s() {
    this.f?.dispose(),
      (this.f = null),
      (this.g = null),
      (this.a = null),
      this.$el.set(null);
  }
  y() {
    !this.a ||
      !this.f ||
      !this.j.length ||
      I(() => {
        (this.g = Ut()),
          I(() => {
            for (const e of this.j) e(this.a);
          }, this.g);
      }, this.f);
  }
  z() {
    this.g?.dispose(), (this.g = null);
  }
  p() {
    if (this.o) return;
    (this.o = !0),
      I(() => {
        for (const n of this.n) n(this.a);
      }, this.d);
    const e = this.a;
    this.s(),
      this.d.dispose(),
      (this.l.length = 0),
      (this.m.length = 0),
      (this.j.length = 0),
      (this.n.length = 0),
      (this.e = null),
      (this.b = null),
      (this.c = null),
      (this.i = ke),
      (this.d = null),
      (this.k = ke),
      (this.h = null),
      e && delete e.$;
  }
  t(e) {
    e.onSetup && this.l.push(e.onSetup.bind(e)),
      e.onAttach && this.m.push(e.onAttach.bind(e)),
      e.onConnect && this.j.push(e.onConnect.bind(e)),
      e.onDestroy && this.n.push(e.onDestroy.bind(e));
  }
  q() {
    if (this.b)
      for (const e of Object.keys(this.b))
        _e(this.b[e]) ? Jt(this.u.bind(this, e)) : Se(this.a, e, this.b[e]);
  }
  r() {
    if (this.c)
      for (const e of Object.keys(this.c))
        _e(this.c[e]) ? Jt(this.v.bind(this, e)) : Oe(this.a, e, this.c[e]);
  }
  u(e) {
    Se(this.a, e, this.b[e].call(this.e));
  }
  v(e) {
    Oe(this.a, e, this.c[e].call(this.e));
  }
}
pn = dn;
function Ni(t) {
  const e = {};
  for (const n of Object.keys(t)) {
    const i = t[n];
    e[n] = Kt(i, i);
  }
  return e;
}
let _t = { $$: null };
function Ri(t, e) {
  return ri(() => {
    _t.$$ = new ki(t, $e(), e);
    const n = new t();
    return (_t.$$.e = n), (_t.$$ = null), n;
  });
}
class $n extends EventTarget {
  constructor() {
    super(), _t.$$ && this.attach(_t);
  }
  get el() {
    return this.$$.a;
  }
  get $el() {
    return this.$$.$el();
  }
  get scope() {
    return this.$$.d;
  }
  get attachScope() {
    return this.$$.f;
  }
  get connectScope() {
    return this.$$.g;
  }
  get $props() {
    return this.$$.i;
  }
  get $state() {
    return this.$$.h;
  }
  get state() {
    return this.$$.k;
  }
  attach({ $$: e }) {
    return (this.$$ = e), e.t(this), this;
  }
  addEventListener(e, n, i) {
    this.listen(e, n, i);
  }
  removeEventListener(e, n, i) {
    this.el?.removeEventListener(e, n, i);
  }
  setAttributes(e) {
    this.$$.b || (this.$$.b = {}), Object.assign(this.$$.b, e);
  }
  setStyles(e) {
    this.$$.c || (this.$$.c = {}), Object.assign(this.$$.c, e);
  }
  setCSSVars(e) {
    this.setStyles(e);
  }
  createEvent(e, ...n) {
    return new Ce(e, n[0]);
  }
  dispatch(e, ...n) {
    if (!this.el) return !1;
    const i = e instanceof Event ? e : new Ce(e, n[0]);
    return (
      Object.defineProperty(i, "target", { get: () => this.$$.e }),
      Je(() => (this.$$[dn]?.(i), this.el.dispatchEvent(i)))
    );
  }
  dispatchEvent(e) {
    return this.dispatch(e);
  }
  listen(e, n, i) {
    return this.el ? un(this.el, e, n, i) : Ae;
  }
}
function Li(t, e) {
  for (const n of t) n(e);
}
function gn(t) {
  return t.replace(/([a-z])([A-Z])/g, "$1-$2").toLowerCase();
}
function Pi(t) {
  return t.replace(/-./g, (e) => e[1].toUpperCase());
}
function Hi(t) {
  return t.charAt(0).toUpperCase() + t.slice(1);
}
const Ne = (t) => (t === null ? "" : t + ""),
  Mi = (t) => (t === null ? null : t + ""),
  Fi = (t) => (t === null ? 0 : Number(t)),
  mn = (t) => t !== null,
  Di = () => null,
  Bi = (t) => (t === null ? [] : JSON.parse(t)),
  Ii = (t) => (t === null ? {} : JSON.parse(t));
function Wi(t) {
  if (t === null) return Mi;
  switch (typeof t) {
    case "undefined":
      return Ne;
    case "string":
      return Ne;
    case "boolean":
      return mn;
    case "number":
      return Fi;
    case "function":
      return Di;
    case "object":
      return Ee(t) ? Bi : Ii;
    default:
      return Ne;
  }
}
const Y = Symbol(0),
  vn = Symbol(0),
  G = Symbol(0),
  Q = Symbol(0);
function ji(t, e) {
  var n, i, s;
  const o = class o extends t {
    constructor(...l) {
      if (
        (super(...l),
        (this[i] = 0),
        (this[s] = null),
        (this.keepAlive = !1),
        (this.forwardKeepAlive = !0),
        (this.$ = I(() => Ri(e), null)),
        this.$.$$.t(this),
        e.props)
      ) {
        const c = this.$props,
          f = Object.getOwnPropertyDescriptors(this);
        for (const a of Object.keys(f))
          a in e.props && (c[a].set(this[a]), delete this[a]);
      }
    }
    static get observedAttributes() {
      if (!this[Y] && e.props) {
        const l = new Map();
        for (const c of Object.keys(e.props)) {
          let f = this.attrs?.[c],
            a = xe(f) ? f : f && f?.attr;
          a !== !1 &&
            (a || (a = gn(c)),
            l.set(a, {
              C: c,
              B: (f && !xe(f) && f?.converter) || Wi(e.props[c]),
            }));
        }
        this[Y] = l;
      }
      return this[Y] ? Array.from(this[Y].keys()) : [];
    }
    get scope() {
      return this.$.$$.d;
    }
    get attachScope() {
      return this.$.$$.f;
    }
    get connectScope() {
      return this.$.$$.g;
    }
    get $props() {
      return this.$.$$.i;
    }
    get $state() {
      return this.$.$$.h;
    }
    get state() {
      return this.$.state;
    }
    attributeChangedCallback(l, c, f) {
      const a = this.constructor;
      if (!a[Y]) {
        super.attributeChangedCallback?.(l, c, f);
        return;
      }
      const h = a[Y].get(l);
      h && (this[h.C] = h.B(f));
    }
    connectedCallback() {
      const l = this.$?.$$;
      if (!l || l.o) return;
      if (this[G] !== 2) {
        zi.call(this);
        return;
      }
      if (!this.isConnected) return;
      this.hasAttribute("keep-alive") && (this.keepAlive = !0),
        l.y(),
        Ee(this[Q]) && Li(this[Q], this),
        (this[Q] = null);
      const c = super.connectedCallback;
      c && I(() => c.call(this), this.connectScope);
    }
    disconnectedCallback() {
      const l = this.$?.$$;
      if (!l || l.o) return;
      l.z();
      const c = super.disconnectedCallback;
      c && c.call(this),
        !this.keepAlive &&
          !this.hasAttribute("keep-alive") &&
          setTimeout(() => {
            requestAnimationFrame(() => {
              this.isConnected || l.p();
            });
          }, 0);
    }
    [((n = Y), (i = G), (s = Q), vn)]() {
      const l = this.$.$$,
        c = this.constructor;
      if (l.o) return;
      const f = c[Y];
      if (f)
        for (const a of this.attributes) {
          let h = f.get(a.name);
          h && h.B && l.i[h.C].set(h.B(this.getAttribute(a.name)));
        }
      l.w(), l.x(this), (this[G] = 2), this.connectedCallback();
    }
    subscribe(l) {
      return this.$.subscribe(l);
    }
    destroy() {
      this.disconnectedCallback(), this.$.destroy();
    }
  };
  o[n] = null;
  let r = o;
  return Vi(r, e), r;
}
function Vi(t, e) {
  const n = t.prototype,
    i = e.prototype;
  if (e.props)
    for (const s of Object.keys(e.props))
      Object.defineProperty(n, s, {
        enumerable: !0,
        configurable: !0,
        get() {
          return this.$props[s]();
        },
        set(r) {
          this.$props[s].set(r);
        },
      });
  if (i[At])
    for (const s of i[At])
      Object.defineProperty(n, s, {
        enumerable: !0,
        configurable: !0,
        get() {
          return this.$[s];
        },
        set(r) {
          this.$[s] = r;
        },
      });
  if (i[xt])
    for (const s of i[xt])
      n[s] = function (...r) {
        return this.$[s](...r);
      };
}
function zi() {
  if (this[G] !== 0) return;
  this[G] = 1;
  const t = qi(this),
    e = t && window.customElements.get(t.localName),
    n = t && t[G] === 2;
  if (t && (!e || !n)) {
    Ui.call(this, t);
    return;
  }
  yn.call(this, t);
}
async function Ui(t) {
  await window.customElements.whenDefined(t.localName),
    t[G] !== 2 && (await new Promise((e) => (t[Q] ?? (t[Q] = [])).push(e))),
    yn.call(this, t);
}
function yn(t) {
  if (this.isConnected) {
    if (t) {
      t.keepAlive &&
        t.forwardKeepAlive &&
        ((this.keepAlive = !0), this.setAttribute("keep-alive", ""));
      const e = this.$.$$.d;
      e && t.$.$$.f.append(e);
    }
    this[vn]();
  }
}
function qi(t) {
  let e = t.parentNode,
    n = t.localName.split("-", 1)[0] + "-";
  for (; e; ) {
    if (e.nodeType === 1 && e.localName.startsWith(n)) return e;
    e = e.parentNode;
  }
  return null;
}
function Yi(t, e = !1) {
  (e || !window.customElements.get(t.tagName)) &&
    window.customElements.define(t.tagName, t);
}
class Xi extends $n {
  subscribe(e) {
    return I(() => Jt(() => e(this.state)), this.$$.d);
  }
  destroy() {
    this.$$.p();
  }
}
function Ki(t, e, n) {
  t[At] || (t[At] = new Set()), t[At].add(e);
}
function Ji(t, e, n) {
  t[xt] || (t[xt] = new Set()), t[xt].add(e);
}
class Zi {
  constructor(e) {
    (this.id = Symbol(0)),
      (this.record = e),
      (this.A = Object.getOwnPropertyDescriptors(e));
  }
  create() {
    const e = {},
      n = new Proxy(e, { get: (i, s) => e[s]() });
    for (const i of Object.keys(this.record)) {
      const s = this.A[i].get;
      e[i] = s ? an(s.bind(n)) : Kt(this.record[i]);
    }
    return e;
  }
  reset(e, n) {
    for (const i of Object.keys(e))
      !this.A[i].get && (!n || n(i)) && e[i].set(this.record[i]);
  }
}
function Gi(t) {
  return hn(t);
}
function Qi(t) {
  return t ? "true" : "false";
}
function bn() {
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
function ts() {
  const t = bn();
  return bt(t.empty), t;
}
function es(t) {
  return Object.keys(t);
}
function ns() {
  let t, e;
  return {
    promise: new Promise((i, s) => {
      (t = i), (e = s);
    }),
    resolve: t,
    reject: e,
  };
}
function is(t) {
  return new Promise((e) => setTimeout(e, t));
}
function ss(t) {
  let e = -1,
    n;
  function i(...s) {
    (n = s),
      !(e >= 0) &&
        (e = window.requestAnimationFrame(() => {
          t.apply(this, n), (e = -1), (n = void 0);
        }));
  }
  return i;
}
const rs =
  typeof window < "u"
    ? "requestIdleCallback" in window
      ? window.requestIdleCallback
      : (t) => window.setTimeout(t, 1)
    : Ae;
function os(t, e) {
  return new Promise((n) => {
    rs((i) => {
      t?.(i), n();
    }, e);
  });
}
var O = {
    fullscreenEnabled: 0,
    fullscreenElement: 1,
    requestFullscreen: 2,
    exitFullscreen: 3,
    fullscreenchange: 4,
    fullscreenerror: 5,
    fullscreen: 6,
  },
  wn = [
    "webkitFullscreenEnabled",
    "webkitFullscreenElement",
    "webkitRequestFullscreen",
    "webkitExitFullscreen",
    "webkitfullscreenchange",
    "webkitfullscreenerror",
    "-webkit-full-screen",
  ],
  An = [
    "mozFullScreenEnabled",
    "mozFullScreenElement",
    "mozRequestFullScreen",
    "mozCancelFullScreen",
    "mozfullscreenchange",
    "mozfullscreenerror",
    "-moz-full-screen",
  ],
  xn = [
    "msFullscreenEnabled",
    "msFullscreenElement",
    "msRequestFullscreen",
    "msExitFullscreen",
    "MSFullscreenChange",
    "MSFullscreenError",
    "-ms-fullscreen",
  ],
  T =
    typeof window < "u" && typeof window.document < "u" ? window.document : {},
  R =
    ("fullscreenEnabled" in T && Object.keys(O)) ||
    (wn[0] in T && wn) ||
    (An[0] in T && An) ||
    (xn[0] in T && xn) ||
    [],
  ls = {
    requestFullscreen: function (t) {
      return t[R[O.requestFullscreen]]();
    },
    requestFullscreenFunction: function (t) {
      return t[R[O.requestFullscreen]];
    },
    get exitFullscreen() {
      return T[R[O.exitFullscreen]].bind(T);
    },
    get fullscreenPseudoClass() {
      return ":" + R[O.fullscreen];
    },
    addEventListener: function (t, e, n) {
      return T.addEventListener(R[O[t]], e, n);
    },
    removeEventListener: function (t, e, n) {
      return T.removeEventListener(R[O[t]], e, n);
    },
    get fullscreenEnabled() {
      return !!T[R[O.fullscreenEnabled]];
    },
    set fullscreenEnabled(t) {},
    get fullscreenElement() {
      return T[R[O.fullscreenElement]];
    },
    set fullscreenElement(t) {},
    get onfullscreenchange() {
      return T[("on" + R[O.fullscreenchange]).toLowerCase()];
    },
    set onfullscreenchange(t) {
      return (T[("on" + R[O.fullscreenchange]).toLowerCase()] = t);
    },
    get onfullscreenerror() {
      return T[("on" + R[O.fullscreenerror]).toLowerCase()];
    },
    set onfullscreenerror(t) {
      return (T[("on" + R[O.fullscreenerror]).toLowerCase()] = t);
    },
  };
const Zt = Math.min,
  tt = Math.max,
  Gt = Math.round,
  Qt = Math.floor,
  X = (t) => ({ x: t, y: t }),
  cs = { left: "right", right: "left", bottom: "top", top: "bottom" },
  us = { start: "end", end: "start" };
function _n(t, e, n) {
  return tt(t, Zt(e, n));
}
function Re(t, e) {
  return typeof t == "function" ? t(e) : t;
}
function at(t) {
  return t.split("-")[0];
}
function Le(t) {
  return t.split("-")[1];
}
function En(t) {
  return t === "x" ? "y" : "x";
}
function Cn(t) {
  return t === "y" ? "height" : "width";
}
function Pe(t) {
  return ["top", "bottom"].includes(at(t)) ? "y" : "x";
}
function Tn(t) {
  return En(Pe(t));
}
function as(t, e, n) {
  n === void 0 && (n = !1);
  const i = Le(t),
    s = Tn(t),
    r = Cn(s);
  let o =
    s === "x"
      ? i === (n ? "end" : "start")
        ? "right"
        : "left"
      : i === "start"
      ? "bottom"
      : "top";
  return e.reference[r] > e.floating[r] && (o = te(o)), [o, te(o)];
}
function fs(t) {
  const e = te(t);
  return [He(t), e, He(e)];
}
function He(t) {
  return t.replace(/start|end/g, (e) => us[e]);
}
function hs(t, e, n) {
  const i = ["left", "right"],
    s = ["right", "left"],
    r = ["top", "bottom"],
    o = ["bottom", "top"];
  switch (t) {
    case "top":
    case "bottom":
      return n ? (e ? s : i) : e ? i : s;
    case "left":
    case "right":
      return e ? r : o;
    default:
      return [];
  }
}
function ds(t, e, n, i) {
  const s = Le(t);
  let r = hs(at(t), n === "start", i);
  return (
    s && ((r = r.map((o) => o + "-" + s)), e && (r = r.concat(r.map(He)))), r
  );
}
function te(t) {
  return t.replace(/left|right|bottom|top/g, (e) => cs[e]);
}
function ps(t) {
  return { top: 0, right: 0, bottom: 0, left: 0, ...t };
}
function $s(t) {
  return typeof t != "number"
    ? ps(t)
    : { top: t, right: t, bottom: t, left: t };
}
function ee(t) {
  return {
    ...t,
    top: t.y,
    left: t.x,
    right: t.x + t.width,
    bottom: t.y + t.height,
  };
}
function Sn(t, e, n) {
  let { reference: i, floating: s } = t;
  const r = Pe(e),
    o = Tn(e),
    u = Cn(o),
    l = at(e),
    c = r === "y",
    f = i.x + i.width / 2 - s.width / 2,
    a = i.y + i.height / 2 - s.height / 2,
    h = i[u] / 2 - s[u] / 2;
  let d;
  switch (l) {
    case "top":
      d = { x: f, y: i.y - s.height };
      break;
    case "bottom":
      d = { x: f, y: i.y + i.height };
      break;
    case "right":
      d = { x: i.x + i.width, y: a };
      break;
    case "left":
      d = { x: i.x - s.width, y: a };
      break;
    default:
      d = { x: i.x, y: i.y };
  }
  switch (Le(e)) {
    case "start":
      d[o] -= h * (n && c ? -1 : 1);
      break;
    case "end":
      d[o] += h * (n && c ? -1 : 1);
      break;
  }
  return d;
}
const gs = async (t, e, n) => {
  const {
      placement: i = "bottom",
      strategy: s = "absolute",
      middleware: r = [],
      platform: o,
    } = n,
    u = r.filter(Boolean),
    l = await (o.isRTL == null ? void 0 : o.isRTL(e));
  let c = await o.getElementRects({ reference: t, floating: e, strategy: s }),
    { x: f, y: a } = Sn(c, i, l),
    h = i,
    d = {},
    p = 0;
  for (let $ = 0; $ < u.length; $++) {
    const { name: m, fn: g } = u[$],
      {
        x: v,
        y: b,
        data: x,
        reset: w,
      } = await g({
        x: f,
        y: a,
        initialPlacement: i,
        placement: h,
        strategy: s,
        middlewareData: d,
        rects: c,
        platform: o,
        elements: { reference: t, floating: e },
      });
    (f = v ?? f),
      (a = b ?? a),
      (d = { ...d, [m]: { ...d[m], ...x } }),
      w &&
        p <= 50 &&
        (p++,
        typeof w == "object" &&
          (w.placement && (h = w.placement),
          w.rects &&
            (c =
              w.rects === !0
                ? await o.getElementRects({
                    reference: t,
                    floating: e,
                    strategy: s,
                  })
                : w.rects),
          ({ x: f, y: a } = Sn(c, h, l))),
        ($ = -1));
  }
  return { x: f, y: a, placement: h, strategy: s, middlewareData: d };
};
async function On(t, e) {
  var n;
  e === void 0 && (e = {});
  const { x: i, y: s, platform: r, rects: o, elements: u, strategy: l } = t,
    {
      boundary: c = "clippingAncestors",
      rootBoundary: f = "viewport",
      elementContext: a = "floating",
      altBoundary: h = !1,
      padding: d = 0,
    } = Re(e, t),
    p = $s(d),
    m = u[h ? (a === "floating" ? "reference" : "floating") : a],
    g = ee(
      await r.getClippingRect({
        element:
          (n = await (r.isElement == null ? void 0 : r.isElement(m))) == null ||
          n
            ? m
            : m.contextElement ||
              (await (r.getDocumentElement == null
                ? void 0
                : r.getDocumentElement(u.floating))),
        boundary: c,
        rootBoundary: f,
        strategy: l,
      })
    ),
    v = a === "floating" ? { ...o.floating, x: i, y: s } : o.reference,
    b = await (r.getOffsetParent == null
      ? void 0
      : r.getOffsetParent(u.floating)),
    x = (await (r.isElement == null ? void 0 : r.isElement(b)))
      ? (await (r.getScale == null ? void 0 : r.getScale(b))) || { x: 1, y: 1 }
      : { x: 1, y: 1 },
    w = ee(
      r.convertOffsetParentRelativeRectToViewportRelativeRect
        ? await r.convertOffsetParentRelativeRectToViewportRelativeRect({
            elements: u,
            rect: v,
            offsetParent: b,
            strategy: l,
          })
        : v
    );
  return {
    top: (g.top - w.top + p.top) / x.y,
    bottom: (w.bottom - g.bottom + p.bottom) / x.y,
    left: (g.left - w.left + p.left) / x.x,
    right: (w.right - g.right + p.right) / x.x,
  };
}
const ms = function (t) {
    return (
      t === void 0 && (t = {}),
      {
        name: "flip",
        options: t,
        async fn(e) {
          var n, i;
          const {
              placement: s,
              middlewareData: r,
              rects: o,
              initialPlacement: u,
              platform: l,
              elements: c,
            } = e,
            {
              mainAxis: f = !0,
              crossAxis: a = !0,
              fallbackPlacements: h,
              fallbackStrategy: d = "bestFit",
              fallbackAxisSideDirection: p = "none",
              flipAlignment: $ = !0,
              ...m
            } = Re(t, e);
          if ((n = r.arrow) != null && n.alignmentOffset) return {};
          const g = at(s),
            v = at(u) === u,
            b = await (l.isRTL == null ? void 0 : l.isRTL(c.floating)),
            x = h || (v || !$ ? [te(u)] : fs(u));
          !h && p !== "none" && x.push(...ds(u, $, p, b));
          const w = [u, ...x],
            P = await On(e, m),
            z = [];
          let M = ((i = r.flip) == null ? void 0 : i.overflows) || [];
          if ((f && z.push(P[g]), a)) {
            const F = as(s, o, b);
            z.push(P[F[0]], P[F[1]]);
          }
          if (
            ((M = [...M, { placement: s, overflows: z }]),
            !z.every((F) => F <= 0))
          ) {
            var gt, mt;
            const F = (((gt = r.flip) == null ? void 0 : gt.index) || 0) + 1,
              E = w[F];
            if (E)
              return {
                data: { index: F, overflows: M },
                reset: { placement: E },
              };
            let _ =
              (mt = M.filter((D) => D.overflows[0] <= 0).sort(
                (D, C) => D.overflows[1] - C.overflows[1]
              )[0]) == null
                ? void 0
                : mt.placement;
            if (!_)
              switch (d) {
                case "bestFit": {
                  var vt;
                  const D =
                    (vt = M.map((C) => [
                      C.placement,
                      C.overflows
                        .filter((y) => y > 0)
                        .reduce((y, rt) => y + rt, 0),
                    ]).sort((C, y) => C[1] - y[1])[0]) == null
                      ? void 0
                      : vt[0];
                  D && (_ = D);
                  break;
                }
                case "initialPlacement":
                  _ = u;
                  break;
              }
            if (s !== _) return { reset: { placement: _ } };
          }
          return {};
        },
      }
    );
  },
  vs = function (t) {
    return (
      t === void 0 && (t = {}),
      {
        name: "shift",
        options: t,
        async fn(e) {
          const { x: n, y: i, placement: s } = e,
            {
              mainAxis: r = !0,
              crossAxis: o = !1,
              limiter: u = {
                fn: (m) => {
                  let { x: g, y: v } = m;
                  return { x: g, y: v };
                },
              },
              ...l
            } = Re(t, e),
            c = { x: n, y: i },
            f = await On(e, l),
            a = Pe(at(s)),
            h = En(a);
          let d = c[h],
            p = c[a];
          if (r) {
            const m = h === "y" ? "top" : "left",
              g = h === "y" ? "bottom" : "right",
              v = d + f[m],
              b = d - f[g];
            d = _n(v, d, b);
          }
          if (o) {
            const m = a === "y" ? "top" : "left",
              g = a === "y" ? "bottom" : "right",
              v = p + f[m],
              b = p - f[g];
            p = _n(v, p, b);
          }
          const $ = u.fn({ ...e, [h]: d, [a]: p });
          return { ...$, data: { x: $.x - n, y: $.y - i } };
        },
      }
    );
  };
function K(t) {
  return kn(t) ? (t.nodeName || "").toLowerCase() : "#document";
}
function k(t) {
  var e;
  return (
    (t == null || (e = t.ownerDocument) == null ? void 0 : e.defaultView) ||
    window
  );
}
function j(t) {
  var e;
  return (e = (kn(t) ? t.ownerDocument : t.document) || window.document) == null
    ? void 0
    : e.documentElement;
}
function kn(t) {
  return t instanceof Node || t instanceof k(t).Node;
}
function V(t) {
  return t instanceof Element || t instanceof k(t).Element;
}
function W(t) {
  return t instanceof HTMLElement || t instanceof k(t).HTMLElement;
}
function Nn(t) {
  return typeof ShadowRoot > "u"
    ? !1
    : t instanceof ShadowRoot || t instanceof k(t).ShadowRoot;
}
function Et(t) {
  const { overflow: e, overflowX: n, overflowY: i, display: s } = L(t);
  return (
    /auto|scroll|overlay|hidden|clip/.test(e + i + n) &&
    !["inline", "contents"].includes(s)
  );
}
function ys(t) {
  return ["table", "td", "th"].includes(K(t));
}
function Me(t) {
  const e = Fe(),
    n = L(t);
  return (
    n.transform !== "none" ||
    n.perspective !== "none" ||
    (n.containerType ? n.containerType !== "normal" : !1) ||
    (!e && (n.backdropFilter ? n.backdropFilter !== "none" : !1)) ||
    (!e && (n.filter ? n.filter !== "none" : !1)) ||
    ["transform", "perspective", "filter"].some((i) =>
      (n.willChange || "").includes(i)
    ) ||
    ["paint", "layout", "strict", "content"].some((i) =>
      (n.contain || "").includes(i)
    )
  );
}
function bs(t) {
  let e = ft(t);
  for (; W(e) && !ne(e); ) {
    if (Me(e)) return e;
    e = ft(e);
  }
  return null;
}
function Fe() {
  return typeof CSS > "u" || !CSS.supports
    ? !1
    : CSS.supports("-webkit-backdrop-filter", "none");
}
function ne(t) {
  return ["html", "body", "#document"].includes(K(t));
}
function L(t) {
  return k(t).getComputedStyle(t);
}
function ie(t) {
  return V(t)
    ? { scrollLeft: t.scrollLeft, scrollTop: t.scrollTop }
    : { scrollLeft: t.pageXOffset, scrollTop: t.pageYOffset };
}
function ft(t) {
  if (K(t) === "html") return t;
  const e = t.assignedSlot || t.parentNode || (Nn(t) && t.host) || j(t);
  return Nn(e) ? e.host : e;
}
function Rn(t) {
  const e = ft(t);
  return ne(e)
    ? t.ownerDocument
      ? t.ownerDocument.body
      : t.body
    : W(e) && Et(e)
    ? e
    : Rn(e);
}
function Ct(t, e, n) {
  var i;
  e === void 0 && (e = []), n === void 0 && (n = !0);
  const s = Rn(t),
    r = s === ((i = t.ownerDocument) == null ? void 0 : i.body),
    o = k(s);
  return r
    ? e.concat(
        o,
        o.visualViewport || [],
        Et(s) ? s : [],
        o.frameElement && n ? Ct(o.frameElement) : []
      )
    : e.concat(s, Ct(s, [], n));
}
function Ln(t) {
  const e = L(t);
  let n = parseFloat(e.width) || 0,
    i = parseFloat(e.height) || 0;
  const s = W(t),
    r = s ? t.offsetWidth : n,
    o = s ? t.offsetHeight : i,
    u = Gt(n) !== r || Gt(i) !== o;
  return u && ((n = r), (i = o)), { width: n, height: i, $: u };
}
function De(t) {
  return V(t) ? t : t.contextElement;
}
function ht(t) {
  const e = De(t);
  if (!W(e)) return X(1);
  const n = e.getBoundingClientRect(),
    { width: i, height: s, $: r } = Ln(e);
  let o = (r ? Gt(n.width) : n.width) / i,
    u = (r ? Gt(n.height) : n.height) / s;
  return (
    (!o || !Number.isFinite(o)) && (o = 1),
    (!u || !Number.isFinite(u)) && (u = 1),
    { x: o, y: u }
  );
}
const ws = X(0);
function Pn(t) {
  const e = k(t);
  return !Fe() || !e.visualViewport
    ? ws
    : { x: e.visualViewport.offsetLeft, y: e.visualViewport.offsetTop };
}
function As(t, e, n) {
  return e === void 0 && (e = !1), !n || (e && n !== k(t)) ? !1 : e;
}
function et(t, e, n, i) {
  e === void 0 && (e = !1), n === void 0 && (n = !1);
  const s = t.getBoundingClientRect(),
    r = De(t);
  let o = X(1);
  e && (i ? V(i) && (o = ht(i)) : (o = ht(t)));
  const u = As(r, n, i) ? Pn(r) : X(0);
  let l = (s.left + u.x) / o.x,
    c = (s.top + u.y) / o.y,
    f = s.width / o.x,
    a = s.height / o.y;
  if (r) {
    const h = k(r),
      d = i && V(i) ? k(i) : i;
    let p = h,
      $ = p.frameElement;
    for (; $ && i && d !== p; ) {
      const m = ht($),
        g = $.getBoundingClientRect(),
        v = L($),
        b = g.left + ($.clientLeft + parseFloat(v.paddingLeft)) * m.x,
        x = g.top + ($.clientTop + parseFloat(v.paddingTop)) * m.y;
      (l *= m.x),
        (c *= m.y),
        (f *= m.x),
        (a *= m.y),
        (l += b),
        (c += x),
        (p = k($)),
        ($ = p.frameElement);
    }
  }
  return ee({ width: f, height: a, x: l, y: c });
}
const xs = [":popover-open", ":modal"];
function Hn(t) {
  return xs.some((e) => {
    try {
      return t.matches(e);
    } catch {
      return !1;
    }
  });
}
function _s(t) {
  let { elements: e, rect: n, offsetParent: i, strategy: s } = t;
  const r = s === "fixed",
    o = j(i),
    u = e ? Hn(e.floating) : !1;
  if (i === o || (u && r)) return n;
  let l = { scrollLeft: 0, scrollTop: 0 },
    c = X(1);
  const f = X(0),
    a = W(i);
  if ((a || (!a && !r)) && ((K(i) !== "body" || Et(o)) && (l = ie(i)), W(i))) {
    const h = et(i);
    (c = ht(i)), (f.x = h.x + i.clientLeft), (f.y = h.y + i.clientTop);
  }
  return {
    width: n.width * c.x,
    height: n.height * c.y,
    x: n.x * c.x - l.scrollLeft * c.x + f.x,
    y: n.y * c.y - l.scrollTop * c.y + f.y,
  };
}
function Es(t) {
  return Array.from(t.getClientRects());
}
function Mn(t) {
  return et(j(t)).left + ie(t).scrollLeft;
}
function Cs(t) {
  const e = j(t),
    n = ie(t),
    i = t.ownerDocument.body,
    s = tt(e.scrollWidth, e.clientWidth, i.scrollWidth, i.clientWidth),
    r = tt(e.scrollHeight, e.clientHeight, i.scrollHeight, i.clientHeight);
  let o = -n.scrollLeft + Mn(t);
  const u = -n.scrollTop;
  return (
    L(i).direction === "rtl" && (o += tt(e.clientWidth, i.clientWidth) - s),
    { width: s, height: r, x: o, y: u }
  );
}
function Ts(t, e) {
  const n = k(t),
    i = j(t),
    s = n.visualViewport;
  let r = i.clientWidth,
    o = i.clientHeight,
    u = 0,
    l = 0;
  if (s) {
    (r = s.width), (o = s.height);
    const c = Fe();
    (!c || (c && e === "fixed")) && ((u = s.offsetLeft), (l = s.offsetTop));
  }
  return { width: r, height: o, x: u, y: l };
}
function Ss(t, e) {
  const n = et(t, !0, e === "fixed"),
    i = n.top + t.clientTop,
    s = n.left + t.clientLeft,
    r = W(t) ? ht(t) : X(1),
    o = t.clientWidth * r.x,
    u = t.clientHeight * r.y,
    l = s * r.x,
    c = i * r.y;
  return { width: o, height: u, x: l, y: c };
}
function Fn(t, e, n) {
  let i;
  if (e === "viewport") i = Ts(t, n);
  else if (e === "document") i = Cs(j(t));
  else if (V(e)) i = Ss(e, n);
  else {
    const s = Pn(t);
    i = { ...e, x: e.x - s.x, y: e.y - s.y };
  }
  return ee(i);
}
function Dn(t, e) {
  const n = ft(t);
  return n === e || !V(n) || ne(n) ? !1 : L(n).position === "fixed" || Dn(n, e);
}
function Os(t, e) {
  const n = e.get(t);
  if (n) return n;
  let i = Ct(t, [], !1).filter((u) => V(u) && K(u) !== "body"),
    s = null;
  const r = L(t).position === "fixed";
  let o = r ? ft(t) : t;
  for (; V(o) && !ne(o); ) {
    const u = L(o),
      l = Me(o);
    !l && u.position === "fixed" && (s = null),
      (
        r
          ? !l && !s
          : (!l &&
              u.position === "static" &&
              !!s &&
              ["absolute", "fixed"].includes(s.position)) ||
            (Et(o) && !l && Dn(t, o))
      )
        ? (i = i.filter((f) => f !== o))
        : (s = u),
      (o = ft(o));
  }
  return e.set(t, i), i;
}
function ks(t) {
  let { element: e, boundary: n, rootBoundary: i, strategy: s } = t;
  const o = [...(n === "clippingAncestors" ? Os(e, this._c) : [].concat(n)), i],
    u = o[0],
    l = o.reduce((c, f) => {
      const a = Fn(e, f, s);
      return (
        (c.top = tt(a.top, c.top)),
        (c.right = Zt(a.right, c.right)),
        (c.bottom = Zt(a.bottom, c.bottom)),
        (c.left = tt(a.left, c.left)),
        c
      );
    }, Fn(e, u, s));
  return {
    width: l.right - l.left,
    height: l.bottom - l.top,
    x: l.left,
    y: l.top,
  };
}
function Ns(t) {
  const { width: e, height: n } = Ln(t);
  return { width: e, height: n };
}
function Rs(t, e, n) {
  const i = W(e),
    s = j(e),
    r = n === "fixed",
    o = et(t, !0, r, e);
  let u = { scrollLeft: 0, scrollTop: 0 };
  const l = X(0);
  if (i || (!i && !r))
    if (((K(e) !== "body" || Et(s)) && (u = ie(e)), i)) {
      const a = et(e, !0, r, e);
      (l.x = a.x + e.clientLeft), (l.y = a.y + e.clientTop);
    } else s && (l.x = Mn(s));
  const c = o.left + u.scrollLeft - l.x,
    f = o.top + u.scrollTop - l.y;
  return { x: c, y: f, width: o.width, height: o.height };
}
function Bn(t, e) {
  return !W(t) || L(t).position === "fixed" ? null : e ? e(t) : t.offsetParent;
}
function In(t, e) {
  const n = k(t);
  if (!W(t) || Hn(t)) return n;
  let i = Bn(t, e);
  for (; i && ys(i) && L(i).position === "static"; ) i = Bn(i, e);
  return i &&
    (K(i) === "html" ||
      (K(i) === "body" && L(i).position === "static" && !Me(i)))
    ? n
    : i || bs(t) || n;
}
const Ls = async function (t) {
  const e = this.getOffsetParent || In,
    n = this.getDimensions;
  return {
    reference: Rs(t.reference, await e(t.floating), t.strategy),
    floating: { x: 0, y: 0, ...(await n(t.floating)) },
  };
};
function Ps(t) {
  return L(t).direction === "rtl";
}
const Hs = {
  convertOffsetParentRelativeRectToViewportRelativeRect: _s,
  getDocumentElement: j,
  getClippingRect: ks,
  getOffsetParent: In,
  getElementRects: Ls,
  getClientRects: Es,
  getDimensions: Ns,
  getScale: ht,
  isElement: V,
  isRTL: Ps,
};
function Ms(t, e) {
  let n = null,
    i;
  const s = j(t);
  function r() {
    var u;
    clearTimeout(i), (u = n) == null || u.disconnect(), (n = null);
  }
  function o(u, l) {
    u === void 0 && (u = !1), l === void 0 && (l = 1), r();
    const { left: c, top: f, width: a, height: h } = t.getBoundingClientRect();
    if ((u || e(), !a || !h)) return;
    const d = Qt(f),
      p = Qt(s.clientWidth - (c + a)),
      $ = Qt(s.clientHeight - (f + h)),
      m = Qt(c),
      v = {
        rootMargin: -d + "px " + -p + "px " + -$ + "px " + -m + "px",
        threshold: tt(0, Zt(1, l)) || 1,
      };
    let b = !0;
    function x(w) {
      const P = w[0].intersectionRatio;
      if (P !== l) {
        if (!b) return o();
        P
          ? o(!1, P)
          : (i = setTimeout(() => {
              o(!1, 1e-7);
            }, 100));
      }
      b = !1;
    }
    try {
      n = new IntersectionObserver(x, { ...v, root: s.ownerDocument });
    } catch {
      n = new IntersectionObserver(x, v);
    }
    n.observe(t);
  }
  return o(!0), r;
}
function Fs(t, e, n, i) {
  i === void 0 && (i = {});
  const {
      ancestorScroll: s = !0,
      ancestorResize: r = !0,
      elementResize: o = typeof ResizeObserver == "function",
      layoutShift: u = typeof IntersectionObserver == "function",
      animationFrame: l = !1,
    } = i,
    c = De(t),
    f = s || r ? [...(c ? Ct(c) : []), ...Ct(e)] : [];
  f.forEach((g) => {
    s && g.addEventListener("scroll", n, { passive: !0 }),
      r && g.addEventListener("resize", n);
  });
  const a = c && u ? Ms(c, n) : null;
  let h = -1,
    d = null;
  o &&
    ((d = new ResizeObserver((g) => {
      let [v] = g;
      v &&
        v.target === c &&
        d &&
        (d.unobserve(e),
        cancelAnimationFrame(h),
        (h = requestAnimationFrame(() => {
          var b;
          (b = d) == null || b.observe(e);
        }))),
        n();
    })),
    c && !l && d.observe(c),
    d.observe(e));
  let p,
    $ = l ? et(t) : null;
  l && m();
  function m() {
    const g = et(t);
    $ &&
      (g.x !== $.x ||
        g.y !== $.y ||
        g.width !== $.width ||
        g.height !== $.height) &&
      n(),
      ($ = g),
      (p = requestAnimationFrame(m));
  }
  return (
    n(),
    () => {
      var g;
      f.forEach((v) => {
        s && v.removeEventListener("scroll", n),
          r && v.removeEventListener("resize", n);
      }),
        a?.(),
        (g = d) == null || g.disconnect(),
        (d = null),
        l && cancelAnimationFrame(p);
    }
  );
}
const Ds = vs,
  Bs = ms,
  Is = (t, e, n) => {
    const i = new Map(),
      s = { platform: Hs, ...n },
      r = { ...s.platform, _c: i };
    return gs(t, e, { ...s, platform: r });
  },
  Wn = (t) => typeof t == "object" && t != null && t.nodeType === 1,
  jn = (t, e) => (!e || t !== "hidden") && t !== "visible" && t !== "clip",
  Be = (t, e) => {
    if (t.clientHeight < t.scrollHeight || t.clientWidth < t.scrollWidth) {
      const n = getComputedStyle(t, null);
      return (
        jn(n.overflowY, e) ||
        jn(n.overflowX, e) ||
        ((i) => {
          const s = ((r) => {
            if (!r.ownerDocument || !r.ownerDocument.defaultView) return null;
            try {
              return r.ownerDocument.defaultView.frameElement;
            } catch {
              return null;
            }
          })(i);
          return (
            !!s &&
            (s.clientHeight < i.scrollHeight || s.clientWidth < i.scrollWidth)
          );
        })(t)
      );
    }
    return !1;
  },
  se = (t, e, n, i, s, r, o, u) =>
    (r < t && o > e) || (r > t && o < e)
      ? 0
      : (r <= t && u <= n) || (o >= e && u >= n)
      ? r - t - i
      : (o > e && u < n) || (r < t && u > n)
      ? o - e + s
      : 0,
  Ws = (t) => {
    const e = t.parentElement;
    return e ?? (t.getRootNode().host || null);
  },
  js = (t, e) => {
    var n, i, s, r;
    if (typeof document > "u") return [];
    const {
        scrollMode: o,
        block: u,
        inline: l,
        boundary: c,
        skipOverflowHiddenElements: f,
      } = e,
      a = typeof c == "function" ? c : (C) => C !== c;
    if (!Wn(t)) throw new TypeError("Invalid target");
    const h = document.scrollingElement || document.documentElement,
      d = [];
    let p = t;
    for (; Wn(p) && a(p); ) {
      if (((p = Ws(p)), p === h)) {
        d.push(p);
        break;
      }
      (p != null &&
        p === document.body &&
        Be(p) &&
        !Be(document.documentElement)) ||
        (p != null && Be(p, f) && d.push(p));
    }
    const $ =
        (i = (n = window.visualViewport) == null ? void 0 : n.width) != null
          ? i
          : innerWidth,
      m =
        (r = (s = window.visualViewport) == null ? void 0 : s.height) != null
          ? r
          : innerHeight,
      { scrollX: g, scrollY: v } = window,
      {
        height: b,
        width: x,
        top: w,
        right: P,
        bottom: z,
        left: M,
      } = t.getBoundingClientRect(),
      {
        top: gt,
        right: mt,
        bottom: vt,
        left: F,
      } = ((C) => {
        const y = window.getComputedStyle(C);
        return {
          top: parseFloat(y.scrollMarginTop) || 0,
          right: parseFloat(y.scrollMarginRight) || 0,
          bottom: parseFloat(y.scrollMarginBottom) || 0,
          left: parseFloat(y.scrollMarginLeft) || 0,
        };
      })(t);
    let E =
        u === "start" || u === "nearest"
          ? w - gt
          : u === "end"
          ? z + vt
          : w + b / 2 - gt + vt,
      _ = l === "center" ? M + x / 2 - F + mt : l === "end" ? P + mt : M - F;
    const D = [];
    for (let C = 0; C < d.length; C++) {
      const y = d[C],
        {
          height: rt,
          width: Lt,
          top: Pt,
          right: ue,
          bottom: ae,
          left: Ht,
        } = y.getBoundingClientRect();
      if (
        o === "if-needed" &&
        w >= 0 &&
        M >= 0 &&
        z <= m &&
        P <= $ &&
        w >= Pt &&
        z <= ae &&
        M >= Ht &&
        P <= ue
      )
        return D;
      const Mt = getComputedStyle(y),
        Ft = parseInt(Mt.borderLeftWidth, 10),
        Dt = parseInt(Mt.borderTopWidth, 10),
        Bt = parseInt(Mt.borderRightWidth, 10),
        It = parseInt(Mt.borderBottomWidth, 10);
      let U = 0,
        q = 0;
      const Wt =
          "offsetWidth" in y ? y.offsetWidth - y.clientWidth - Ft - Bt : 0,
        jt =
          "offsetHeight" in y ? y.offsetHeight - y.clientHeight - Dt - It : 0,
        fe =
          "offsetWidth" in y
            ? y.offsetWidth === 0
              ? 0
              : Lt / y.offsetWidth
            : 0,
        he =
          "offsetHeight" in y
            ? y.offsetHeight === 0
              ? 0
              : rt / y.offsetHeight
            : 0;
      if (h === y)
        (U =
          u === "start"
            ? E
            : u === "end"
            ? E - m
            : u === "nearest"
            ? se(v, v + m, m, Dt, It, v + E, v + E + b, b)
            : E - m / 2),
          (q =
            l === "start"
              ? _
              : l === "center"
              ? _ - $ / 2
              : l === "end"
              ? _ - $
              : se(g, g + $, $, Ft, Bt, g + _, g + _ + x, x)),
          (U = Math.max(0, U + v)),
          (q = Math.max(0, q + g));
      else {
        (U =
          u === "start"
            ? E - Pt - Dt
            : u === "end"
            ? E - ae + It + jt
            : u === "nearest"
            ? se(Pt, ae, rt, Dt, It + jt, E, E + b, b)
            : E - (Pt + rt / 2) + jt / 2),
          (q =
            l === "start"
              ? _ - Ht - Ft
              : l === "center"
              ? _ - (Ht + Lt / 2) + Wt / 2
              : l === "end"
              ? _ - ue + Bt + Wt
              : se(Ht, ue, Lt, Ft, Bt + Wt, _, _ + x, x));
        const { scrollLeft: qe, scrollTop: Ye } = y;
        (U =
          he === 0
            ? 0
            : Math.max(
                0,
                Math.min(Ye + U / he, y.scrollHeight - rt / he + jt)
              )),
          (q =
            fe === 0
              ? 0
              : Math.max(
                  0,
                  Math.min(qe + q / fe, y.scrollWidth - Lt / fe + Wt)
                )),
          (E += Ye - U),
          (_ += qe - q);
      }
      D.push({ el: y, top: U, left: q });
    }
    return D;
  };
var Ie;
const re = window,
  dt = re.trustedTypes,
  Vn = dt ? dt.createPolicy("lit-html", { createHTML: (t) => t }) : void 0,
  We = "$lit$",
  J = `lit$${(Math.random() + "").slice(9)}$`,
  zn = "?" + J,
  Vs = `<${zn}>`,
  nt = document,
  Tt = () => nt.createComment(""),
  St = (t) => t === null || (typeof t != "object" && typeof t != "function"),
  Un = Array.isArray,
  zs = (t) => Un(t) || typeof t?.[Symbol.iterator] == "function",
  je = `[ 	
\f\r]`,
  Ot = /<(?:(!--|\/[^a-zA-Z])|(\/?[a-zA-Z][^>\s]*)|(\/?$))/g,
  qn = /-->/g,
  Yn = />/g,
  it = RegExp(
    `>|${je}(?:([^\\s"'>=/]+)(${je}*=${je}*(?:[^ 	
\f\r"'\`<>=]|("|')|))|$)`,
    "g"
  ),
  Xn = /'/g,
  Kn = /"/g,
  Jn = /^(?:script|style|textarea|title)$/i,
  Us =
    (t) =>
    (e, ...n) => ({ _$litType$: t, strings: e, values: n }),
  qs = Us(1),
  pt = Symbol.for("lit-noChange"),
  A = Symbol.for("lit-nothing"),
  Zn = new WeakMap(),
  st = nt.createTreeWalker(nt, 129, null, !1);
function Gn(t, e) {
  if (!Array.isArray(t) || !t.hasOwnProperty("raw"))
    throw Error("invalid template strings array");
  return Vn !== void 0 ? Vn.createHTML(e) : e;
}
const Ys = (t, e) => {
  const n = t.length - 1,
    i = [];
  let s,
    r = e === 2 ? "<svg>" : "",
    o = Ot;
  for (let u = 0; u < n; u++) {
    const l = t[u];
    let c,
      f,
      a = -1,
      h = 0;
    for (; h < l.length && ((o.lastIndex = h), (f = o.exec(l)), f !== null); )
      (h = o.lastIndex),
        o === Ot
          ? f[1] === "!--"
            ? (o = qn)
            : f[1] !== void 0
            ? (o = Yn)
            : f[2] !== void 0
            ? (Jn.test(f[2]) && (s = RegExp("</" + f[2], "g")), (o = it))
            : f[3] !== void 0 && (o = it)
          : o === it
          ? f[0] === ">"
            ? ((o = s ?? Ot), (a = -1))
            : f[1] === void 0
            ? (a = -2)
            : ((a = o.lastIndex - f[2].length),
              (c = f[1]),
              (o = f[3] === void 0 ? it : f[3] === '"' ? Kn : Xn))
          : o === Kn || o === Xn
          ? (o = it)
          : o === qn || o === Yn
          ? (o = Ot)
          : ((o = it), (s = void 0));
    const d = o === it && t[u + 1].startsWith("/>") ? " " : "";
    r +=
      o === Ot
        ? l + Vs
        : a >= 0
        ? (i.push(c), l.slice(0, a) + We + l.slice(a) + J + d)
        : l + J + (a === -2 ? (i.push(void 0), u) : d);
  }
  return [Gn(t, r + (t[n] || "<?>") + (e === 2 ? "</svg>" : "")), i];
};
class Nt {
  constructor({ strings: e, _$litType$: n }, i) {
    let s;
    this.parts = [];
    let r = 0,
      o = 0;
    const u = e.length - 1,
      l = this.parts,
      [c, f] = Ys(e, n);
    if (
      ((this.el = Nt.createElement(c, i)),
      (st.currentNode = this.el.content),
      n === 2)
    ) {
      const a = this.el.content,
        h = a.firstChild;
      h.remove(), a.append(...h.childNodes);
    }
    for (; (s = st.nextNode()) !== null && l.length < u; ) {
      if (s.nodeType === 1) {
        if (s.hasAttributes()) {
          const a = [];
          for (const h of s.getAttributeNames())
            if (h.endsWith(We) || h.startsWith(J)) {
              const d = f[o++];
              if ((a.push(h), d !== void 0)) {
                const p = s.getAttribute(d.toLowerCase() + We).split(J),
                  $ = /([.?@])?(.*)/.exec(d);
                l.push({
                  type: 1,
                  index: r,
                  name: $[2],
                  strings: p,
                  ctor:
                    $[1] === "."
                      ? Ks
                      : $[1] === "?"
                      ? Zs
                      : $[1] === "@"
                      ? Gs
                      : oe,
                });
              } else l.push({ type: 6, index: r });
            }
          for (const h of a) s.removeAttribute(h);
        }
        if (Jn.test(s.tagName)) {
          const a = s.textContent.split(J),
            h = a.length - 1;
          if (h > 0) {
            s.textContent = dt ? dt.emptyScript : "";
            for (let d = 0; d < h; d++)
              s.append(a[d], Tt()),
                st.nextNode(),
                l.push({ type: 2, index: ++r });
            s.append(a[h], Tt());
          }
        }
      } else if (s.nodeType === 8)
        if (s.data === zn) l.push({ type: 2, index: r });
        else {
          let a = -1;
          for (; (a = s.data.indexOf(J, a + 1)) !== -1; )
            l.push({ type: 7, index: r }), (a += J.length - 1);
        }
      r++;
    }
  }
  static createElement(e, n) {
    const i = nt.createElement("template");
    return (i.innerHTML = e), i;
  }
}
function $t(t, e, n = t, i) {
  var s, r, o, u;
  if (e === pt) return e;
  let l =
    i !== void 0
      ? (s = n._$Co) === null || s === void 0
        ? void 0
        : s[i]
      : n._$Cl;
  const c = St(e) ? void 0 : e._$litDirective$;
  return (
    l?.constructor !== c &&
      ((r = l?._$AO) === null || r === void 0 || r.call(l, !1),
      c === void 0 ? (l = void 0) : ((l = new c(t)), l._$AT(t, n, i)),
      i !== void 0
        ? (((o = (u = n)._$Co) !== null && o !== void 0 ? o : (u._$Co = []))[
            i
          ] = l)
        : (n._$Cl = l)),
    l !== void 0 && (e = $t(t, l._$AS(t, e.values), l, i)),
    e
  );
}
class Xs {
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
        el: { content: i },
        parts: s,
      } = this._$AD,
      r = ((n = e?.creationScope) !== null && n !== void 0 ? n : nt).importNode(
        i,
        !0
      );
    st.currentNode = r;
    let o = st.nextNode(),
      u = 0,
      l = 0,
      c = s[0];
    for (; c !== void 0; ) {
      if (u === c.index) {
        let f;
        c.type === 2
          ? (f = new Rt(o, o.nextSibling, this, e))
          : c.type === 1
          ? (f = new c.ctor(o, c.name, c.strings, this, e))
          : c.type === 6 && (f = new Qs(o, this, e)),
          this._$AV.push(f),
          (c = s[++l]);
      }
      u !== c?.index && ((o = st.nextNode()), u++);
    }
    return (st.currentNode = nt), r;
  }
  v(e) {
    let n = 0;
    for (const i of this._$AV)
      i !== void 0 &&
        (i.strings !== void 0
          ? (i._$AI(e, i, n), (n += i.strings.length - 2))
          : i._$AI(e[n])),
        n++;
  }
}
class Rt {
  constructor(e, n, i, s) {
    var r;
    (this.type = 2),
      (this._$AH = A),
      (this._$AN = void 0),
      (this._$AA = e),
      (this._$AB = n),
      (this._$AM = i),
      (this.options = s),
      (this._$Cp = (r = s?.isConnected) === null || r === void 0 || r);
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
    (e = $t(this, e, n)),
      St(e)
        ? e === A || e == null || e === ""
          ? (this._$AH !== A && this._$AR(), (this._$AH = A))
          : e !== this._$AH && e !== pt && this._(e)
        : e._$litType$ !== void 0
        ? this.g(e)
        : e.nodeType !== void 0
        ? this.$(e)
        : zs(e)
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
    this._$AH !== A && St(this._$AH)
      ? (this._$AA.nextSibling.data = e)
      : this.$(nt.createTextNode(e)),
      (this._$AH = e);
  }
  g(e) {
    var n;
    const { values: i, _$litType$: s } = e,
      r =
        typeof s == "number"
          ? this._$AC(e)
          : (s.el === void 0 &&
              (s.el = Nt.createElement(Gn(s.h, s.h[0]), this.options)),
            s);
    if (((n = this._$AH) === null || n === void 0 ? void 0 : n._$AD) === r)
      this._$AH.v(i);
    else {
      const o = new Xs(r, this),
        u = o.u(this.options);
      o.v(i), this.$(u), (this._$AH = o);
    }
  }
  _$AC(e) {
    let n = Zn.get(e.strings);
    return n === void 0 && Zn.set(e.strings, (n = new Nt(e))), n;
  }
  T(e) {
    Un(this._$AH) || ((this._$AH = []), this._$AR());
    const n = this._$AH;
    let i,
      s = 0;
    for (const r of e)
      s === n.length
        ? n.push((i = new Rt(this.k(Tt()), this.k(Tt()), this, this.options)))
        : (i = n[s]),
        i._$AI(r),
        s++;
    s < n.length && (this._$AR(i && i._$AB.nextSibling, s), (n.length = s));
  }
  _$AR(e = this._$AA.nextSibling, n) {
    var i;
    for (
      (i = this._$AP) === null || i === void 0 || i.call(this, !1, !0, n);
      e && e !== this._$AB;

    ) {
      const s = e.nextSibling;
      e.remove(), (e = s);
    }
  }
  setConnected(e) {
    var n;
    this._$AM === void 0 &&
      ((this._$Cp = e),
      (n = this._$AP) === null || n === void 0 || n.call(this, e));
  }
}
class oe {
  constructor(e, n, i, s, r) {
    (this.type = 1),
      (this._$AH = A),
      (this._$AN = void 0),
      (this.element = e),
      (this.name = n),
      (this._$AM = s),
      (this.options = r),
      i.length > 2 || i[0] !== "" || i[1] !== ""
        ? ((this._$AH = Array(i.length - 1).fill(new String())),
          (this.strings = i))
        : (this._$AH = A);
  }
  get tagName() {
    return this.element.tagName;
  }
  get _$AU() {
    return this._$AM._$AU;
  }
  _$AI(e, n = this, i, s) {
    const r = this.strings;
    let o = !1;
    if (r === void 0)
      (e = $t(this, e, n, 0)),
        (o = !St(e) || (e !== this._$AH && e !== pt)),
        o && (this._$AH = e);
    else {
      const u = e;
      let l, c;
      for (e = r[0], l = 0; l < r.length - 1; l++)
        (c = $t(this, u[i + l], n, l)),
          c === pt && (c = this._$AH[l]),
          o || (o = !St(c) || c !== this._$AH[l]),
          c === A ? (e = A) : e !== A && (e += (c ?? "") + r[l + 1]),
          (this._$AH[l] = c);
    }
    o && !s && this.j(e);
  }
  j(e) {
    e === A
      ? this.element.removeAttribute(this.name)
      : this.element.setAttribute(this.name, e ?? "");
  }
}
class Ks extends oe {
  constructor() {
    super(...arguments), (this.type = 3);
  }
  j(e) {
    this.element[this.name] = e === A ? void 0 : e;
  }
}
const Js = dt ? dt.emptyScript : "";
class Zs extends oe {
  constructor() {
    super(...arguments), (this.type = 4);
  }
  j(e) {
    e && e !== A
      ? this.element.setAttribute(this.name, Js)
      : this.element.removeAttribute(this.name);
  }
}
class Gs extends oe {
  constructor(e, n, i, s, r) {
    super(e, n, i, s, r), (this.type = 5);
  }
  _$AI(e, n = this) {
    var i;
    if ((e = (i = $t(this, e, n, 0)) !== null && i !== void 0 ? i : A) === pt)
      return;
    const s = this._$AH,
      r =
        (e === A && s !== A) ||
        e.capture !== s.capture ||
        e.once !== s.once ||
        e.passive !== s.passive,
      o = e !== A && (s === A || r);
    r && this.element.removeEventListener(this.name, this, s),
      o && this.element.addEventListener(this.name, this, e),
      (this._$AH = e);
  }
  handleEvent(e) {
    var n, i;
    typeof this._$AH == "function"
      ? this._$AH.call(
          (i =
            (n = this.options) === null || n === void 0 ? void 0 : n.host) !==
            null && i !== void 0
            ? i
            : this.element,
          e
        )
      : this._$AH.handleEvent(e);
  }
}
class Qs {
  constructor(e, n, i) {
    (this.element = e),
      (this.type = 6),
      (this._$AN = void 0),
      (this._$AM = n),
      (this.options = i);
  }
  get _$AU() {
    return this._$AM._$AU;
  }
  _$AI(e) {
    $t(this, e);
  }
}
const Qn = re.litHtmlPolyfillSupport;
Qn?.(Nt, Rt),
  ((Ie = re.litHtmlVersions) !== null && Ie !== void 0
    ? Ie
    : (re.litHtmlVersions = [])
  ).push("2.8.0");
const tr = (t, e, n) => {
  var i, s;
  const r = (i = n?.renderBefore) !== null && i !== void 0 ? i : e;
  let o = r._$litPart$;
  if (o === void 0) {
    const u = (s = n?.renderBefore) !== null && s !== void 0 ? s : null;
    r._$litPart$ = o = new Rt(e.insertBefore(Tt(), u), u, void 0, n ?? {});
  }
  return o._$AI(t), o;
};
const er = (t) => t.strings === void 0;
const Ve = {
    ATTRIBUTE: 1,
    CHILD: 2,
    PROPERTY: 3,
    BOOLEAN_ATTRIBUTE: 4,
    EVENT: 5,
    ELEMENT: 6,
  },
  ze =
    (t) =>
    (...e) => ({ _$litDirective$: t, values: e });
class ti {
  constructor(e) {}
  get _$AU() {
    return this._$AM._$AU;
  }
  _$AT(e, n, i) {
    (this._$Ct = e), (this._$AM = n), (this._$Ci = i);
  }
  _$AS(e, n) {
    return this.update(e, n);
  }
  update(e, n) {
    return this.render(...n);
  }
}
const kt = (t, e) => {
    var n, i;
    const s = t._$AN;
    if (s === void 0) return !1;
    for (const r of s)
      (i = (n = r)._$AO) === null || i === void 0 || i.call(n, e, !1), kt(r, e);
    return !0;
  },
  le = (t) => {
    let e, n;
    do {
      if ((e = t._$AM) === void 0) break;
      (n = e._$AN), n.delete(t), (t = e);
    } while (n?.size === 0);
  },
  ei = (t) => {
    for (let e; (e = t._$AM); t = e) {
      let n = e._$AN;
      if (n === void 0) e._$AN = n = new Set();
      else if (n.has(t)) break;
      n.add(t), sr(e);
    }
  };
function nr(t) {
  this._$AN !== void 0
    ? (le(this), (this._$AM = t), ei(this))
    : (this._$AM = t);
}
function ir(t, e = !1, n = 0) {
  const i = this._$AH,
    s = this._$AN;
  if (s !== void 0 && s.size !== 0)
    if (e)
      if (Array.isArray(i))
        for (let r = n; r < i.length; r++) kt(i[r], !1), le(i[r]);
      else i != null && (kt(i, !1), le(i));
    else kt(this, t);
}
const sr = (t) => {
  var e, n, i, s;
  t.type == Ve.CHILD &&
    (((e = (i = t)._$AP) !== null && e !== void 0) || (i._$AP = ir),
    ((n = (s = t)._$AQ) !== null && n !== void 0) || (s._$AQ = nr));
};
let rr = class extends ti {
  constructor() {
    super(...arguments), (this._$AN = void 0);
  }
  _$AT(e, n, i) {
    super._$AT(e, n, i), ei(this), (this.isConnected = e._$AU);
  }
  _$AO(e, n = !0) {
    var i, s;
    e !== this.isConnected &&
      ((this.isConnected = e),
      e
        ? (i = this.reconnected) === null || i === void 0 || i.call(this)
        : (s = this.disconnected) === null || s === void 0 || s.call(this)),
      n && (kt(this, e), le(this));
  }
  setValue(e) {
    if (er(this._$Ct)) this._$Ct._$AI(e, this);
    else {
      const n = [...this._$Ct._$AH];
      (n[this._$Ci] = e), this._$Ct._$AI(n, this, 0);
    }
  }
  disconnected() {}
  reconnected() {}
};
const or = (t) => t ?? A;
class ce extends ti {
  constructor(e) {
    if ((super(e), (this.et = A), e.type !== Ve.CHILD))
      throw Error(
        this.constructor.directiveName + "() can only be used in child bindings"
      );
  }
  render(e) {
    if (e === A || e == null) return (this.ft = void 0), (this.et = e);
    if (e === pt) return e;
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
}
(ce.directiveName = "unsafeHTML"), (ce.resultType = 1);
const lr = ze(ce);
class Ue extends ce {}
(Ue.directiveName = "unsafeSVG"), (Ue.resultType = 2);
const cr = ze(Ue);
export {
  or as $,
  Ji as A,
  I as B,
  Xi as C,
  Ce as D,
  Ae as E,
  on as F,
  Qi as G,
  Ti as H,
  Oi as I,
  hi as J,
  Gi as K,
  Ut as L,
  js as M,
  Ai as N,
  yi as O,
  bi as P,
  wi as Q,
  Pi as R,
  Zi as S,
  bn as T,
  ji as U,
  $n as V,
  Yi as W,
  ze as X,
  rr as Y,
  Ve as Z,
  A as _,
  di as a,
  tr as a0,
  _i as a1,
  qs as a2,
  cr as a3,
  lr as a4,
  mn as a5,
  pi as a6,
  _e as a7,
  ts as a8,
  fi as a9,
  vi as aa,
  $e as ab,
  is as ac,
  es as ad,
  Fs as ae,
  Is as af,
  Bs as ag,
  Ds as ah,
  Te as b,
  Si as c,
  Ee as d,
  Jt as e,
  xi as f,
  Je as g,
  ls as h,
  xe as i,
  ns as j,
  Xt as k,
  un as l,
  Se as m,
  fn as n,
  bt as o,
  oi as p,
  ss as q,
  Hi as r,
  Kt as s,
  li as t,
  hn as u,
  gn as v,
  os as w,
  Oe as x,
  an as y,
  Ki as z,
};
