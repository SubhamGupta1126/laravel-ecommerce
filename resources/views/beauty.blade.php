<html>
    <head>
        <title>Ethinic Wear</title>
        <style>
               *{
                padding:0%;
                margin:0%;
            }
            html,body{
                height:100%;
                width:100%;
            }
            nav{
                height:40px;
                background-color:white;
                border-style:solid;
                border-width:0.5px;
                display:flex;
            }
            .b1{
                height:30px;
                width:79px;
                margin-left:32px;
                margin-top:5px;
            }

            .b2{
                margin-top:11px;
                height:30px;
                width:350px;
                margin-left:25px;
            }
            .b3{
                margin-left:115px;
                margin-top:11px;
                height:30px;
                width:50px;
            }
            .b4{
                margin-left:15px;
                margin-top:11px;
                height:30px;
                width:50px;
            }
            .undernav{
                height:450px;
                background-color:white;
            }
            .part1{
                display:flex;
                flex-wrap:wrap;
            }
            .undernav1{
                height:180px;
                width:120px;
                background-color:white;
                margin:20px;
                margin-right:34px;
                margin-left:34px;
                border-style:solid;
                border-width:0.5px;
                border-radius:5px
            }
            .addcart{
                height:15px;
                
                width:60px;
                margin-left:30px;
                margin-top:5px;
                display:flex;
                justify-content:center;
                align-items:center;
                border-style:solid;
                border-width:0.5px;
                border-radius:5px;
                
            }
        </style>
    </head>
    <body>
        <nav>
            <div class="b1">
                <a href="/">
                    <img style="height:100%;width:100%" src="https://www.meesho.com/assets/svgicons/meeshoLogo.svg">
                </a>
            </div>
            <div class="b2">
                <form method=get action="/search">
                    <input style="width:300px" type=text placeholder="search" name=productsearch>
                    <input type=submit value="search" name=search>
                </form>
            </div>
            <div class="b3">
                <p style="font-size:x-small;display:flex;justify-content:center;align-items:center">👤</p>
                <p style="font-size:x-small;color:grey;display:flex;justify-content:center;align-items:center">Profile</p>
            </div>
            <div class="b4">
                <a href="/cart/view">
                    <p style="font-size:xx-small;display:flex;justify-content:center;align-items:center">🛒</p>
                    <p style="font-size:xx-small;color:grey;display:flex;justify-content:center;align-items:center">Cart</p>
                </a>
            </div>
        </nav>
        <div class="undernav">
            <div class="part1">
                @foreach($ethinicwear as $i)
                <div class="undernav1">
                    <img style="height:65%;width:90%;margin-left:5px;margin-right:5px" src="{{$i->image}}">
                    <p style="font-size:13px;text-align:center;margin-top:3px">{{$i->name}}</p>
                    <p style="font-size:13px;text-align:center;margin-top:5px">₹{{$i->price}}</p>
                    <a href="{{ route('cart.add',$i->id) }}">
                        <div class="addcart">
                            <p style="font-size:x-small">Add to Cart</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </body>
</html>

