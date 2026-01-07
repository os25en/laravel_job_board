<div>
    <h1>kkk</h1>
    <h3>My name:{{ $name }}</h3>
    @foreach ($jobs as $job)
    
     <div>{{ $job ['title'] }}:{{ $job['salary'] }}</div>
    
    @endforeach
</div>
