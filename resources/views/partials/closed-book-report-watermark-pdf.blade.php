@if(!empty($closedBookWatermark))
<style type="text/css">
    .closed-book-wm-wrap {
        position: fixed;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        z-index: 2147483645;
        pointer-events: none;
        overflow: visible;
    }
    .closed-book-wm-wrap span {
        position: absolute;
        left: 50%;
        top: 42%;
        transform: translate(-50%, -50%) rotate(-32deg);
        -webkit-transform: translate(-50%, -50%) rotate(-32deg);
        font-size: 52pt;
        font-weight: bold;
        color: #b91c1c;
        opacity: 0.12;
        letter-spacing: 0.18em;
        white-space: nowrap;
        font-family: 'DejaVu Sans', DejaVu Sans, Arial, sans-serif;
    }
</style>
<div class="closed-book-wm-wrap"><span>TUTUP BUKU</span></div>
@endif
