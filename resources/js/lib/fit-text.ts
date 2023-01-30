const addEvent = (el, type, fn) => {
  if (el.addEventListener) el.addEventListener(type, fn, false);
  else el.attachEvent("on" + type, fn);
};

const extend = (obj, ext) => {
  for (var key in ext) if (ext.hasOwnProperty(key)) obj[key] = ext[key];
  return obj;
};

export const fitText = (el, options) => {
  var settings = extend(
    {
      minSize: -1 / 0,
      maxSize: 1 / 0,
      unit: "px",
      compressor: 1,
    },
    options
  );

  var fit = function (el) {

    const resizer = () => {
      el.style.fontSize = Math.max(Math.min(el.clientWidth / (settings.compressor * 10), parseFloat(settings.maxSize)), parseFloat(settings.minSize)) + settings.unit;
    };

    // Call once to set.
    resizer();

    // Bind events
    // If you have any js library which support Events, replace this part
    // and remove addEvent function (or use original jQuery version)
    addEvent(window, "resize", resizer);
    addEvent(window, "orientationchange", resizer);
  };

  if (el.length) for (var i = 0; i < el.length; i++) fit(el[i]);
  else fit(el);

  // return set of elements
  return el;
};
