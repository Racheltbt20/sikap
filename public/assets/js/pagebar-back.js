function pagebarBack(event, fallbackUrl) {
  event.preventDefault();
  if (window.history.length > 1 && document.referrer && new URL(document.referrer).origin === window.location.origin) {
    window.history.back();
  } else {
    window.location.href = fallbackUrl;
  }
  return false;
}