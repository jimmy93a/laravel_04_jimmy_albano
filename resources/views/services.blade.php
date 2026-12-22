<x-layout>

    <div class="container-fluid min-vh-100 bgimage">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-12">
                <h1 class="text-center display-1 fw-bold m-5">I miei Articoli</h1>
            </div>
                @foreach ($argoments as $argoment)
                <div class="col-12 col-md-3 mb-3">

                    <!-- Facendo in questo modo passiamo i dati dell'array alla componente card, prima dava errore perchè $argoment non lo trovava -->
                    <x-card 
                    
                    argomentId="{{$argoment['id']}}"
                    argomentTitle="{{$argoment['title']}}"
                    argomentImg="{{$argoment['img']}}"
                    argomentContent="{{$argoment['content']}}"
                    
                    >                
                    </x-card>
                </div>
                @endforeach
        </div>
    </div>

</x-layout>
