<div>
    {{-- Success is as dangerous as failure. --}}
    <div x-data>
        {{-- Listado Usuarios Componente --}}
        <div x-show="!$wire.verformulario" id="divuserlist" class="py-4">
            <!-- Listado de Usuarios -->
            @include('livewire.usuarios.usuarios-tabla')
        </div>

        <!-- Formulario de usuarios -->
        <div x-show="$wire.verformulario" id="divuserform" class="mt-6">
            @include('livewire.usuarios.'.$view)
        </div>
        
        <script>
            window.addEventListener('loaderShow', event => {
                $('.spinner-load').show();
            });
            window.addEventListener('loaderHide', event => {
                $('.spinner-load').hide();
            });
            window.addEventListener('successUpdated', event => {
                toastr.info(event.detail.mensaje);
            });
            function verUserList() {
                $('#divuserform').hide();
                $('#divuserlist').show();
            }
            function verUserForm() {
                $('#divuserlist').hide();
                $('#divuserform').show();
            }
        </script>
    </div>
</div>
