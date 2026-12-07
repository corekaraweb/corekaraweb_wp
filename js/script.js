const spNaviButton = document.querySelector(".sp-navi-button");
spNaviButton.addEventListener("click", () => {
  const spNavi = document.querySelector(".sp-navi");
  spNavi.classList.toggle("active");
  spNaviButton.classList.toggle("active");
});

// トップに戻るボタン
const totopButton = document.getElementById("totop");
if (totopButton !== null) {
  totopButton.addEventListener("click", function (e) {
    e.preventDefault();
    if (window.innerWidth <= 820) {
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    } else {
      const content = document.getElementById("content");
      content.scrollTo({
        top: 0,
        behavior: "smooth",
      });
      sass;
    }
  });
}
// ページスクロール
window.addEventListener("scroll", function () {
  const scrollTopBtn = document.getElementById("totop");
  if (scrollTopBtn === null) {
    return;
  }
  const footer = document.querySelector("footer");
  if (footer === null) {
    return;
  }
  const footerTop = footer.getBoundingClientRect().top + window.scrollY;
  const windowHeight = window.innerHeight;
  const scrollY = window.scrollY;
  if (scrollY + windowHeight > footerTop + 20) {
    scrollTopBtn.style.bottom = `${windowHeight - (footerTop - scrollY) + 30}px`;
  } else {
    scrollTopBtn.style.bottom = "30px";
  }
});
// リサイズ
window.addEventListener("resize", function () {
  const totopButton = document.getElementById("totop");
  if (window.innerWidth >= 820) {
    totopButton.style.display = "block";
  }
});
// ページロード
document.addEventListener("DOMContentLoaded", function () {
  const fadeInOut = function (element) {
    const children = element.children;
    if (children.length === 0) {
      return;
    }
    const bar = document.querySelector(".fade-progress span");
    if (bar === null) {
      return;
    }
    const time = 8000;
    const transitionSpeed = "2s";
    let current = 0;
    let percentTime = 0;
    let tick;

    function performFade() {
      Array.from(children).forEach((child, index) => {
        if (index === current) {
          child.style.opacity = "0";
        }
      });
      current = current === children.length - 1 ? 0 : current + 1;
      Array.from(children).forEach((child, index) => {
        if (index === current) {
          child.style.opacity = "1";
        }
      });
    }

    function reset() {
      percentTime = 0;
      bar.style.width = "0";
      clearInterval(tick);
    }

    function start() {
      reset();
      tick = setInterval(interval, 10);
    }

    function interval() {
      percentTime = percentTime + 1000 / time;
      bar.style.width = percentTime + "%";
      if (percentTime >= 100) {
        performFade();
        start();
      }
    }

    Array.from(children).forEach((child, index) => {
      child.style.transitionProperty = "opacity";
      child.style.transitionDuration = transitionSpeed;
      if (index === current) {
        child.style.opacity = "1";
      } else {
        child.style.opacity = "0";
      }
    });

    start();
  };
  if (document.querySelector(".fade-img-list") !== null) {
    fadeInOut(document.querySelector(".fade-img-list"));
  }
});
