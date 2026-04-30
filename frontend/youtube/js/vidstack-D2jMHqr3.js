import {
  F as p,
  i as h,
  j as B,
  a6 as g,
  ab as O,
  l as m,
  B as x,
  aa as $,
  D as u,
  d as b,
  a as y,
} from "./vidstack-HBV4wejy.js";
import { i as j, g as F } from "./vidstack-B9K5wbCk.js";
function R(i, t) {
  const e = new URLSearchParams();
  for (const s of Object.keys(t)) e.set(s, t[s] + "");
  return i + "?" + e.toString();
}
function _(i, t = "preconnect") {
  const e = document.querySelector(`link[href="${i}"]`);
  if (!p(e)) return !0;
  const s = document.createElement("link");
  return (
    (s.rel = t),
    (s.href = i),
    (s.crossOrigin = "true"),
    document.head.append(s),
    !0
  );
}
const l = {};
function A(i) {
  if (l[i]) return l[i].promise;
  const t = B(),
    e = document.querySelector(`script[src="${i}"]`);
  if (!p(e)) return t.resolve(), t.promise;
  const s = document.createElement("script");
  return (
    (s.src = i),
    (s.onload = () => {
      t.resolve(), delete l[i];
    }),
    (s.onerror = () => {
      t.reject(), delete l[i];
    }),
    setTimeout(() => document.head.append(s), 0),
    t.promise
  );
}
function T(i) {
  return i === "use-credentials" ? "include" : h(i) ? "same-origin" : void 0;
}
function N({ title: i, src: t, download: e }) {
  const s = g(e) || e === "" ? t.src : h(e) ? e : e?.url;
  return U({ url: s, src: t, download: e })
    ? {
        url: s,
        name: (!g(e) && !h(e) && e?.filename) || i.toLowerCase() || "media",
      }
    : null;
}
function U({ url: i, src: t, download: e }) {
  return h(i) && ((e && e !== !0) || j(t) || F(t));
}
const P = Symbol(0),
  D = Symbol(0),
  G = Symbol(0),
  V = Symbol(0),
  Z = Symbol(0),
  M = Symbol(0),
  q = Symbol(0),
  r = { Db: P, ma: D, Eb: G, Z: V, hb: Z, _: M, Mf: q };
function L(i, t) {
  for (let e = 0, s = i.length; e < s; e++) if (f(i[e], t)) return i[e];
  return null;
}
function f(i, t) {
  return t >= i.startTime && t < i.endTime;
}
function v(i, t, e) {
  let s = null,
    n = O();
  function a() {
    const o = h(t) ? [t] : t,
      c = i.toArray().find((d) => o.includes(d.kind) && d.mode === "showing");
    if (c !== s) {
      if (!c) {
        e(null), (s = null);
        return;
      }
      c.readyState == 2
        ? e(c)
        : (e(null),
          x(() => {
            const d = m(
              c,
              "load",
              () => {
                e(c), d();
              },
              { once: !0 }
            );
          }, n)),
        (s = c);
    }
  }
  return a(), m(i, "mode-change", a);
}
function Q(i, t, e) {
  v(i, t, (s) => {
    if (!s) {
      e("");
      return;
    }
    const n = () => {
      const a = s?.activeCues[0];
      e(a?.text || "");
    };
    n(), m(s, "cue-change", n);
  });
}
var w, S, C;
class J extends $ {
  constructor(t) {
    super(),
      (this.id = ""),
      (this.label = ""),
      (this.language = ""),
      (this.default = !1),
      (this.Z = !1),
      (this.ua = 0),
      (this.U = "disabled"),
      (this.Nf = {}),
      (this.$c = []),
      (this.B = []),
      (this.Fb = []),
      (this[w] = 0),
      (this[S] = null),
      (this[C] = null);
    for (const e of Object.keys(t)) this[e] = t[e];
    this.type || (this.type = "vtt"),
      t.content ? this._h(t) : t.src || (this[r.ma] = 2);
  }
  static createId(t) {
    return `vds-${t.type}-${t.kind}-${t.src ?? t.label ?? "?"}`;
  }
  get metadata() {
    return this.Nf;
  }
  get regions() {
    return this.$c;
  }
  get cues() {
    return this.B;
  }
  get activeCues() {
    return this.Fb;
  }
  get readyState() {
    return this[r.ma];
  }
  get mode() {
    return this.U;
  }
  set mode(t) {
    this.setMode(t);
  }
  addCue(t, e) {
    let s = 0,
      n = this.B.length;
    for (s = 0; s < n && !(t.endTime <= this.B[s].startTime); s++);
    s === n ? this.B.push(t) : this.B.splice(s, 0, t),
      t instanceof TextTrackCue || this[r._]?.track.addCue(t),
      this.dispatchEvent(new u("add-cue", { detail: t, trigger: e })),
      f(t, this.ua) && this[r.Eb](this.ua, e);
  }
  removeCue(t, e) {
    const s = this.B.indexOf(t);
    if (s >= 0) {
      const n = this.Fb.includes(t);
      this.B.splice(s, 1),
        this[r._]?.track.removeCue(t),
        this.dispatchEvent(new u("remove-cue", { detail: t, trigger: e })),
        n && this[r.Eb](this.ua, e);
    }
  }
  setMode(t, e) {
    this.U !== t &&
      ((this.U = t),
      t === "disabled"
        ? ((this.Fb = []), this.Of())
        : this.readyState === 2
        ? this[r.Eb](this.ua, e)
        : this.Pf(),
      this.dispatchEvent(new u("mode-change", { detail: this, trigger: e })),
      this[r.hb]?.());
  }
  [((w = r.ma), (S = r.hb), (C = r._), r.Eb)](t, e) {
    if (((this.ua = t), this.mode === "disabled" || !this.B.length)) return;
    const s = [];
    for (let a = 0, o = this.B.length; a < o; a++) {
      const c = this.B[a];
      f(c, t) && s.push(c);
    }
    let n = s.length !== this.Fb.length;
    if (!n) {
      for (let a = 0; a < s.length; a++)
        if (!this.Fb.includes(s[a])) {
          n = !0;
          break;
        }
    }
    (this.Fb = s), n && this.Of(e);
  }
  [r.Z]() {
    (this.Z = !0), this.U !== "disabled" && this.Pf();
  }
  _h(t) {

    import("https://cdn.vidstack.io/captions").then(
      ({ parseText: e, VTTCue: s, VTTRegion: n }) => {
        !h(t.content) || t.type === "json"
          ? (this.Qf(t.content, s, n), this.readyState !== 3 && this.Ga())
          : e(t.content, { type: t.type }).then(({ cues: a, regions: o }) => {
              (this.B = a), (this.$c = o), this.Ga();
            });
      }
    );
    
  }
  async Pf() {
    if (!(!this.Z || this[r.ma] > 0)) {
      if (
        ((this[r.ma] = 1), this.dispatchEvent(new u("load-start")), !this.src)
      ) {
        this.Ga();
        return;
      }
      try {
        const {
            parseResponse: t,
            VTTCue: e,
            VTTRegion: s,
          } = await import("https://cdn.vidstack.io/captions"),
          n = this[r.Db]?.(),
          a = fetch(this.src, {
            headers:
              this.type === "json"
                ? { "Content-Type": "application/json" }
                : void 0,
            credentials: T(n),
          });
        if (this.type === "json") this.Qf(await (await a).text(), e, s);
        else {
          const {
            errors: o,
            metadata: c,
            regions: d,
            cues: k,
          } = await t(a, { type: this.type, encoding: this.encoding });
          if (o[0]?.code === 0) throw o[0];
          (this.Nf = c), (this.$c = d), (this.B = k);
        }
        this.Ga();
      } catch (t) {
        this.Rf(t);
      }
    }
  }
  Ga() {
    if (((this[r.ma] = 2), !this.src || this.type !== "vtt")) {
      const e = this[r._];
      if (e && !e.managed) for (const s of this.B) e.track.addCue(s);
    }
    const t = new u("load");
    this[r.Eb](this.ua, t), this.dispatchEvent(t);
  }
  Rf(t) {
    (this[r.ma] = 3), this.dispatchEvent(new u("error", { detail: t }));
  }
  Qf(t, e, s) {
    try {
      const { regions: n, cues: a } = E(t, e, s);
      (this.$c = n), (this.B = a);
    } catch (n) {
      this.Rf(n);
    }
  }
  Of(t) {
    this.dispatchEvent(new u("cue-change", { trigger: t }));
  }
}
const I = /captions|subtitles/;
function K(i) {
  return I.test(i.kind);
}
function E(i, t, e) {
  const s = h(i) ? JSON.parse(i) : i;
  let n = [],
    a = [];
  return (
    s.regions && e && (n = s.regions.map((o) => Object.assign(new e(), o))),
    (s.cues || b(s)) &&
      (a = (b(s) ? s : s.cues)
        .filter((o) => y(o.startTime) && y(o.endTime))
        .map((o) => Object.assign(new t(0, 0, ""), o))),
    { regions: n, cues: a }
  );
}
export {
  r as T,
  J as a,
  f as b,
  N as c,
  E as d,
  Q as e,
  L as f,
  T as g,
  R as h,
  K as i,
  A as l,
  _ as p,
  v as w,
};
