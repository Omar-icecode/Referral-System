<x-layout>
    <a href="/accounts" class="btn btn-secondary mt-2 btn-sm">back</a>
    <div class="border shadow-sm w-50 m-auto mt-4 rounded p-5">
        <div class="">
            <h4 class="text-primary text-center">
                Manage User
            </h4>
        </div>
        <div class="">
            <form action="/update/user/{{$user->id}}" method="POST">
                @method('PUT')
                @csrf
                <div class='mb-3'>
                    <label for="" class="form-label">Username</label>
                    <input type="text" name='username' class='form-control' value="{{$user->username}}" placeholder="enter username">    
                    @error('username')
                    <p class="text-danger text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class='mb-3'>
                    <label for="" class="form-label">Access Type</label>
                    <select name="access_type" class="form-select">
                        <option value="" disabled selected>select access type</option>
                        <option value="Full Access">Full Access</option>
                        <option value="Admin Access">Admin Access</option>
                    </select>
                    @error('access-type')
                    <p class="text-danger text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>

                <input type="submit" value='Update User' class='btn btn-primary form-control mt-2'>
            </form>
            <hr class="my-4">
            <form action='/user/password/{{$user->id}}' method="POST">
                @method('PUT')
                @csrf
                <div class='mb-3'>
                    <label for="" class="form-label">Password</label>
                    <input type="password" name="password" class='form-control' placeholder="enter password">    
                    @error('password')
                    <p class="text-danger text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class='mb-3'>
                    <label for="" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class='form-control' placeholder="confirm password">
                    @error('password_confirmation')
                    <p class="text-danger text-xs mt-1">{{$message}}</p>
                    @enderror    
                </div>
                <button class="btn btn-secondary btn-sm mt-4">Change Password</button>
            </form>
        </div>
    </div>
</x-layout>


