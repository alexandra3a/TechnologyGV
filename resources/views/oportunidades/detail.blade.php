<x-app-layout>
    <div class="py-12 w-ful">
        <div class="w-full p-2 m-2 sm:px-4 lg:px-8">
            <div class="ergo-page-shell">
                <div class="ergo-page-content ergo-section-stack">
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div>
                            <p class="ergo-kicker">Oportunidades</p>
                            <h2 class="ergo-page-title">Oportunidad # {{ $oportunidad->id }}</h2>
                            <p class="ergo-page-copy">Gestiona el registro, archivos y cotizaciones relacionadas desde una vista modular y mas clara.</p>
                        </div>

                        <div class="ergo-summary-card">
                            <span class="ergo-summary-label">Operacion</span>
                            <div class="ergo-summary-value">Seguimiento activo</div>
                            <p class="ergo-summary-copy">Actualiza datos comerciales, adjunta archivos y avanza a cotizacion desde el mismo flujo.</p>
                        </div>
                    </div>

                    <input type="text" class="hidden" id="oportunidades_id" value="{{ $oportunidad->id }}">

                    <div class="ergo-section-stack">
                        <ul id="tabs" class="ergo-tabs">
                            <li class="ergo-tab-item"><a class="ergo-tab-link" id="default-tab" href="#registro">Registro</a></li>
                            <li class="ergo-tab-item"><a class="ergo-tab-link" href="#archivos">Archivos</a></li>
                            <li class="ergo-tab-item"><a class="ergo-tab-link" href="#cotizacion">Cotizacion</a></li>
                        </ul>

                        <div id="tab-contents">
                            <div id="registro" class="ergo-tab-panel">
                                @include('oportunidades.tabs.registro')
                            </div>
                            <div id="archivos" class="hidden ergo-tab-panel">
                                @include('oportunidades.tabs.archivos')
                            </div>
                            <div id="cotizacion" class="hidden ergo-tab-panel">
                                @include('oportunidades.tabs.cotizaciones')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<input class="hidden" type="number" id="inversionista_id" value="" />

<script>
    var inversionista_id = $("#inversionista_id").val();

    let tabsContainer = document.querySelector("#tabs");
    let tabTogglers = tabsContainer.querySelectorAll("a");

    tabTogglers.forEach(function(toggler) {
        toggler.addEventListener("click", function(e) {
            e.preventDefault();

            let tabName = this.getAttribute("href");
            let tabContents = document.querySelector("#tab-contents");

            for (let i = 0; i < tabContents.children.length; i++) {
                tabTogglers[i].parentElement.classList.remove("is-active");
                tabContents.children[i].classList.remove("hidden");
                if ("#" + tabContents.children[i].id === tabName) {
                    continue;
                }
                tabContents.children[i].classList.add("hidden");
            }

            e.target.parentElement.classList.add("is-active");
        });
    });

    document.getElementById("default-tab").click();
</script>
