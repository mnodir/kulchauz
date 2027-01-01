<section class="sami-menu-page app-hidden" id="catalog" aria-label="Katalog">
    <div class="sami-hero" id="menuHeroBar">
        <div class="sami-hero-left" id="samiHeroHome">
            <span class="sami-eyebrow">KULCHA BY DEYA</span>
            <h2 class="sami-greeting" id="samiGreeting">Xayrli kun</h2>
        </div>
        <div class="sami-hero-left" id="samiHeroBack" hidden>
            <button type="button" class="sami-back-btn" id="backToCatsBtn">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                <span id="backToCatsLabel">Bosh ekran</span>
            </button>
        </div>
        <div class="sami-hero-right">
            <div class="sami-lang-pills" id="samiLangPills" role="group" aria-label="Til tanlash">
                <button type="button" class="sami-lp" data-lang-pill="uz">UZ</button>
                <button type="button" class="sami-lp" data-lang-pill="ru">RU</button>
                <button type="button" class="sami-lp" data-lang-pill="en">EN</button>
            </div>
        </div>
    </div>

    <div class="sami-cat-stage" id="catShowcase" aria-label="Menyu kategoriyalari">
        <div class="sami-cat-grid" id="samiCatGrid"></div>
    </div>

    <div class="sami-prod-stage" id="catProductsWrap" aria-live="polite" hidden>
        <div class="sami-prod-head">
            <h2 id="catName"></h2>
            <span id="catCount"></span>
        </div>
        <div class="grid sami-prod-grid" id="grid"></div>
    </div>
</section>
<script type="application/json" id="kulchaCatalogCategories">@json($catalogCategories ?? [])</script>
<script type="application/json" id="kulchaCatalogProducts">@json($dbProducts ?? [])</script>
<script type="application/json" id="kulchaCatalogSets">@json($dbSets ?? [])</script>
