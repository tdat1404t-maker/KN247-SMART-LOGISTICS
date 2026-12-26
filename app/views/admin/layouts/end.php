
        </div> <!-- kn-admin-content -->

    </main> <!-- kn-admin-main -->

</div> <!-- kn-admin-shell -->


<!-- XỬ LÝ THÔNG BÁO ADMIN DÙNG CHUNG -->
<script>

(() => {

    const notices = document.querySelectorAll(
        '.kn-admin-notice.success[data-admin-flash], ' +
        '#knShipperFlash, ' +
        '#knAssignmentFlash'
    );

    notices.forEach(function (notice) {

        notice.classList.add(
            'kn-admin-floating-toast'
        );

        document.body.appendChild(notice);

        setTimeout(function () {

            notice.classList.add(
                'kn-admin-toast-hide'
            );

            setTimeout(function () {

                notice.remove();

            }, 250);

        }, 3500);

    });

})();

</script>

</body>

</html>
