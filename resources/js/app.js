import './bootstrap';

window.goBackOrHome = function (homeUrl) {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = homeUrl;
    }
};
