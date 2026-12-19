/************************************
スムーススクロール
*************************************/
// スクロール自体は CSS（_reset.scss の scroll-behavior）で行い、ここでは読み込み完了の目印だけを付ける
// 読み込み中から有効にすると、#付きの URL で開いたときに目的の位置までスクロールで待たされるため
function enableSmoothScroll() {
  // load 時点のブラウザによるハッシュ位置への移動を終えてから有効にするため、1フレーム待つ
  const enable = () => requestAnimationFrame(() => document.documentElement.classList.add("is-loaded"));

  if (document.readyState === "complete") {
    enable();
  } else {
    window.addEventListener("load", enable, { once: true });
  }
}


/************************************
ハンバーガーメニュー
*************************************/
// 開閉アニメーションとスクロールロックはCSS側（@starting-style / :has()）で処理
function headerMenu() {
  const menuTrigger = document.getElementById("js-menu-trigger");
  const menu = document.getElementById("js-menu");

  if (!menuTrigger || !menu) return;

  // メニューを開いている間、Tab キーで背面へフォーカスが抜けないようにする対象（ヘッダー以外の兄弟要素）
  const header = menu.closest("header");
  const background = header?.parentElement ? [...header.parentElement.children].filter((el) => el !== header) : [];

  const isOpen = () => menu.classList.contains("is-open");

  const setOpen = (open) => {
    menu.classList.toggle("is-open", open);
    menuTrigger.classList.toggle("active", open);
    // 開閉状態をスクリーンリーダーに伝える
    menuTrigger.setAttribute("aria-expanded", String(open));
    background.forEach((el) => {
      el.inert = open;
    });
  };

  menuTrigger.addEventListener("click", () => setOpen(!isOpen()));

  menu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => setOpen(false));
  });

  // Esc キーで閉じ、フォーカスを開閉ボタンへ戻す
  document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape" || !isOpen()) return;
    setOpen(false);
    menuTrigger.focus();
  });
}


/************************************
スクロールフェード（.view01〜.view05）
表示領域に入ったら .view-on を一度だけ付与（アニメーション本体は_fade.scss）
data-delay="ミリ秒" で遅延を指定可能
*************************************/
document.addEventListener("DOMContentLoaded", () => {
  const targets = document.querySelectorAll(".view01, .view02, .view03, .view04, .view05");
  if (targets.length === 0) return;

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      const target = entry.target;
      const delay = Number(target.dataset.delay) || 0;
      setTimeout(() => target.classList.add("view-on"), delay);
      observer.unobserve(target);
    });
  });

  targets.forEach((target) => observer.observe(target));
});


/************************************
スライドアニメーション
*************************************/
// 開閉アニメーションはCSS側（grid-template-rows）で処理
function slideToggle() {
  const btns = document.querySelectorAll(".js-slide-h_btn");
  const slides = document.querySelectorAll(".js-slide-h");

  if (btns.length === 0 || slides.length === 0) return;

  btns.forEach((btn, index) => {
    const slide = slides[index];
    if (!slide) return;

    // 開閉状態と開閉する対象をスクリーンリーダーに伝える
    slide.id ||= `js-slide-h-${index + 1}`;
    btn.setAttribute("aria-controls", slide.id);
    btn.setAttribute("aria-expanded", String(slide.classList.contains("js-active")));

    btn.addEventListener("click", () => {
      const open = slide.classList.toggle("js-active");
      btn.classList.toggle("js-active", open);
      btn.setAttribute("aria-expanded", String(open));
    });
  });
}


/************************************
アコーディオン
Web Animations APIで開閉アニメーションを制御
*************************************/
// アニメーションの時間とイージング
const animTiming = {
  duration: 400,
  easing: "ease-out",
};

// 閉じるときのキーフレーム（height: "auto"だとうまく計算されないため要素の高さを指定する）
const closingAnimKeyframes = (content) => [
  { height: content.offsetHeight + "px", opacity: 1 },
  { height: 0, opacity: 0 },
];

// 開くときのキーフレーム
const openingAnimKeyframes = (content) => [
  { height: 0, opacity: 0 },
  { height: content.offsetHeight + "px", opacity: 1 },
];

function setUpAccordion() {
  const details = document.querySelectorAll(".js-details");
  const RUNNING_VALUE = "running"; // アニメーション実行中に付与するカスタムデータ属性の値
  const IS_OPENED_CLASS = "is-opened"; // アイコン操作用のクラス名
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  details.forEach((element) => {
    const summary = element.querySelector(".js-summary");
    const content = element.querySelector(".js-content");

    if (!summary || !content) return;

    summary.addEventListener("click", (event) => {
      // 動きを減らす設定の利用者にはアニメーションせず、ブラウザ標準の開閉に任せる
      if (reducedMotion.matches) {
        element.classList.toggle(IS_OPENED_CLASS, !element.open);
        return;
      }

      event.preventDefault();

      // 連打防止。アニメーション中はクリックを受け付けない
      if (element.dataset.animStatus === RUNNING_VALUE) return;

      if (element.open) {
        // 閉じるときの処理
        element.classList.remove(IS_OPENED_CLASS);
        const closingAnim = content.animate(closingAnimKeyframes(content), animTiming);
        element.dataset.animStatus = RUNNING_VALUE;

        closingAnim.onfinish = () => {
          element.removeAttribute("open");
          element.dataset.animStatus = "";
        };
      } else {
        // 開くときの処理
        element.setAttribute("open", "true");
        element.classList.add(IS_OPENED_CLASS);
        const openingAnim = content.animate(openingAnimKeyframes(content), animTiming);
        element.dataset.animStatus = RUNNING_VALUE;

        openingAnim.onfinish = () => {
          element.dataset.animStatus = "";
        };
      }
    });
  });
}


/************************************
タブ切り替え
*************************************/
// .tab は同じ親要素の直下に並べる（親要素をタブの一覧として扱う）
function tabSelect() {
  const tabs = [...document.querySelectorAll(".tab")];
  const contents = [...document.querySelectorAll(".tab-content")];

  if (tabs.length === 0) return;

  // タブの一覧（親要素）を特定できないマークアップでは、role を付けるとかえって不正になるためクラスの切り替えだけを行う
  const tabList = tabs[0].parentElement;
  const useAria = tabList !== null && tabs.every((tab) => tab.parentElement === tabList);

  const select = (index) => {
    tabs.forEach((tab, i) => {
      const selected = i === index;
      tab.classList.toggle("active", selected);
      if (useAria) {
        tab.setAttribute("aria-selected", String(selected));
        // Tab キーでは選択中のタブだけに止まり、タブ間は矢印キーで移動する
        tab.tabIndex = selected ? 0 : -1;
      }
    });
    contents.forEach((content, i) => content.classList.toggle("show", i === index));
  };

  // 矢印キーなどで移動する先のタブ（端まで行ったら反対側へ回る）
  const getNextIndex = (key, index) => {
    switch (key) {
      case "ArrowRight":
      case "ArrowDown":
        return (index + 1) % tabs.length;
      case "ArrowLeft":
      case "ArrowUp":
        return (index - 1 + tabs.length) % tabs.length;
      case "Home":
        return 0;
      case "End":
        return tabs.length - 1;
      default:
        return -1;
    }
  };

  if (useAria) {
    tabList.setAttribute("role", "tablist");
  }

  // 最初から選択されているタブがなければ、先頭のタブに Tab キーで止まれるようにする
  const initialIndex = Math.max(
    0,
    tabs.findIndex((tab) => tab.classList.contains("active")),
  );

  tabs.forEach((tab, index) => {
    tab.addEventListener("click", () => select(index));

    if (!useAria) return;

    // タブとパネルの役割・対応関係をスクリーンリーダーに伝える
    const content = contents[index];
    tab.setAttribute("role", "tab");
    tab.setAttribute("aria-selected", String(tab.classList.contains("active")));
    tab.tabIndex = index === initialIndex ? 0 : -1;
    tab.id ||= `js-tab-${index + 1}`;
    if (content) {
      content.id ||= `js-tab-content-${index + 1}`;
      content.setAttribute("role", "tabpanel");
      content.setAttribute("aria-labelledby", tab.id);
      tab.setAttribute("aria-controls", content.id);
    }

    tab.addEventListener("keydown", (e) => {
      // button 以外の要素で作られたタブでも、Enter / Space で選択できるようにする
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        select(index);
        return;
      }

      const nextIndex = getNextIndex(e.key, index);
      if (nextIndex === -1) return;

      e.preventDefault();
      select(nextIndex);
      tabs[nextIndex].focus();
    });
  });
}


/************************************
実行
*************************************/
document.addEventListener("DOMContentLoaded", () => {
  enableSmoothScroll();
  headerMenu();
  slideToggle();
  setUpAccordion();
  tabSelect();
});
