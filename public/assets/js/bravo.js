'use strict';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-dismiss]').forEach((element) => {
        element.addEventListener('click', () => element.remove());
    });
});
