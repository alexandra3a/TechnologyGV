<div>
    <div x-data>
        <div x-show="!$wire.verformulario" id="divuserlist" class="py-4">
            @include('livewire.usuarios.usuarios-tabla')
        </div>

        <div x-show="$wire.verformulario" id="divuserform" class="mt-6">
            @include('livewire.usuarios.'.$view)
        </div>

        <script>
            window.addEventListener('successUpdated', event => {
                toastr.success(event.detail.mensaje);
            });

            window.addEventListener('warningUpdated', event => {
                toastr.warning(event.detail.mensaje);
            });
        </script>
    </div>
</div>
