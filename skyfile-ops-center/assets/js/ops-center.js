(function () {
  const metricEls = document.querySelectorAll('[data-metric]');
  if (!metricEls.length) {
    return;
  }

  metricEls.forEach((el) => {
    el.setAttribute('title', 'Demo metric value. Replace with live data integration.');
  });
})();
