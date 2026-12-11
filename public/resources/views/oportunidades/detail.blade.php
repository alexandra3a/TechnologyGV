<x-app-layout>
    <div class="py-12 w-ful">
        <div class="w-full p-2 m-2 sm:px-4 lg:px-8">
            <div class="flex flex-wrap w-auto lg:w-full">
                <!-- component -->
                <div class="w-full py-2 mx-auto bg-white rounded-lg shadow-lg lg:px-4 lg:pl-4 lg:ml-4 " style="height: 700px;">    
                    <div>
                        <div class="grid grid-cols-12 mt-2">
                            <div class="col-span-10">
                                <h2 class="text-xl font-semibold leading-tight text-center ergo-text-plomo md:text-left">
                                    OPORTUNIDAD # {{ $oportunidad->id }}
                                </h2> 
                            </div>
                        </div>
                        <input type="text" class="hidden" id="oportunidades_id" value="{{ $oportunidad->id }}">        
                        <!-- component -->
                        <div class="w-full mx-auto mt-4 rounded">
                            <!-- Tabs -->
                            <ul id="tabs" class="inline-flex w-full px-1 pt-2 overflow-x-auto md:overflow-y-hidden">
                                <li class="px-4 py-2 -mb-px font-semibold border-b-2 border-blue-400 rounded-t opacity-50 ergo-text-turquesa"><a id="default-tab" href="#registro">Registro</a></li>
                                <li class="px-4 py-2 font-semibold rounded-t opacity-50 ergo-text-turquesa"><a href="#archivos">Archivos</a></li>
                                <li class="px-4 py-2 font-semibold rounded-t opacity-50 ergo-text-turquesa"><a href="#cotizacion">Cotización</a></li>
                            </ul>
            
                            <!-- Tab Contents -->
                            <div id="tab-contents">
                                <div id="registro" class="p-4">
                                    @include('oportunidades.tabs.registro')
                                </div>
                                <div id="archivos" class="hidden p-4">
                                    @include('oportunidades.tabs.archivos')
                                </div>
                                <div id="cotizacion" class="hidden p-4">
                                    @include('oportunidades.tabs.cotizaciones')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout><input class="hidden" type="number" id="inversionista_id" value="" />



<script>    
    var inversionista_id = $("#inversionista_id").val();
    
    let tabsContainer = document.querySelector("#tabs");
    
    let tabTogglers = tabsContainer.querySelectorAll("a");
    //console.log(tabTogglers);
    
    tabTogglers.forEach(function(toggler) {
        toggler.addEventListener("click", function(e) {
            e.preventDefault();
            
            let tabName = this.getAttribute("href");
            
            let tabContents = document.querySelector("#tab-contents");
            
            for (let i = 0; i < tabContents.children.length; i++) {
            
            tabTogglers[i].parentElement.classList.remove("border-blue-400", "border-b",  "-mb-px", "opacity-100");  tabContents.children[i].classList.remove("hidden");
            if ("#" + tabContents.children[i].id === tabName) {
            continue;
            }
            tabContents.children[i].classList.add("hidden");
            
            }
            e.target.parentElement.classList.add("border-blue-400", "border-b-4", "-mb-px", "opacity-100");
        });
    });
    
    document.getElementById("default-tab").click();

</script>