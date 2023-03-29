/**
 * customer.ts Common Script File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Yahya Al Omar <yahya.a@codendot.com>
 * @since Thursday, November 17, 2022, 11:15 AM GMT+2
 *
 */
import AOS from 'aos';
import 'aos/dist/aos.css';


(() => {

    function main() {
        // initialize aos animation lib
        AOS.init();

        // Get the body element
        const body = document.querySelector('body');

        // Remove the "loader-init" class and add the "loaded" class to the body element
        body?.classList.remove('loader-init');
        body?.classList.add('loaded');

        // Bind a "beforeunload" event to the window object
        window.addEventListener('beforeunload', function () {
            // Remove the "loaded" class and add the "reload" class to the body element
            body?.classList.remove('loaded');
            body?.classList.add('reload');
        });




    }

    document.addEventListener("readystatechange", async (event: any) => {
        if (event.target.readyState === 'complete') {
            main()
        }
    })




})()