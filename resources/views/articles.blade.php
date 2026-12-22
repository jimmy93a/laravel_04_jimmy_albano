<x-layout>

    <div class="container-fluid min-vh-100 bgimage">
        <a href="{{route('services')}}" class="btn m-2">Indietro</a>
        <div class="row justify-content-center align-items-center flex-column h-100">
            <div class="col-12 col-md-6 text-center">
                <h1 class="text-center display-1 fw-bold m-5">{{$argoment['title']}}</h1>
                <img src="{{$argoment['img']}}" class="card-img-top img_custom heigth-custom" alt="Immagine di {{$argoment['title']}}">
            </div>
            <div class="col-12 col-md-6">
                <h3 class="text-center display-5 m-5 white-text">{{$argoment['content']}}</h3>
                <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eos, quo perspiciatis. Quasi labore recusandae sed minus, commodi et accusantium officiis maxime impedit sunt id explicabo, corrupti obcaecati fugit. In, dolor.</p>
            </div>
        
        </div>
    </div>

</x-layout>