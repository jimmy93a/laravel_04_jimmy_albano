<x-layout>

    <div class="container-fluid min-vh-100 bgimage">
        <a href="{{route('about-us')}}" class="btn m-2">Indietro</a>

        <div class="row justify-content-center align-items-center h-100">
            <div class="col-12 col-md-6 text-center">
                <img src="{{$teacher['img']}}" class="card-img-top img_custom heigth-custom " alt="Immagine di {{$teacher['name']}}">
                <h1 class="text-center display-1 fw-bold m-5">{{$teacher['name']}} {{$teacher['surname']}}</h1>
            </div>
            <div class="col-12 col-md-6">
                <h3 class="text-center display-3 m-5 white-text">{{$teacher['role']}}</h3>
                <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eos, quo perspiciatis. Quasi labore recusandae sed minus, commodi et accusantium officiis maxime impedit sunt id explicabo, corrupti obcaecati fugit. In, dolor.</p>
            </div>
            <div class="col-12">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, suscipit molestias provident quia, quae ipsam inventore facere voluptates saepe numquam ab, minus quis soluta? Necessitatibus, facilis. Ea eos nulla reprehenderit.
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, suscipit molestias provident quia, quae ipsam inventore facere voluptates saepe numquam ab, minus quis soluta? Necessitatibus, facilis. Ea eos nulla reprehenderit.Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, suscipit molestias provident quia, quae ipsam inventore facere voluptates saepe numquam ab, minus quis soluta? Necessitatibus, facilis. Ea eos nulla reprehenderit.Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore, suscipit molestias provident quia, quae ipsam inventore facere voluptates saepe numquam ab, minus quis soluta? Necessitatibus, facilis. Ea eos nulla reprehenderit.
                </p>
            </div>
        
        </div>
    </div>

</x-layout>