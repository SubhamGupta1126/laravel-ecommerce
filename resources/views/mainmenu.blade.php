<html>
    <head>
        <title>main menu</title>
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
                height:200px;
                background-color:blue;
                
            }
            .undernav2{
                height:30px;
                background-color:pink;
                display:flex;
                justify-content:center;
                align-items:center;
            }
            .undernav2_1{
                height:20px;
                width:98%;
                background-color:white;
                border-width:1px;
                border-color:lightpink;
                border-radius:5px;
                border-style:solid;
                display:flex;
                justify-content:center;
                align-items:center;
            }
            .undernav_2_1_1{
                height:96%;
                width:100px;
                margin:15px;
                display:flex;
                justify-content:center;
                align-items:center;
            }
            .undernav3{
                height:180px;
                display:flex;
                justify-content:center;
                align-items:center;
            }
            .undernav3_1{
                height:100px;
                width:100px;
                margin:20px;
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
                <p style="font-size:x-small;display:flex;justify-content:center;align-item:center">👤</p>
                <p style="font-size:x-small;color:grey;display:flex;justify-content:center;align-item:center">Profile</p>
            </div>
            <div class="b4">
                <a href="/cart/view">
                    <p style="font-size:xx-small;display:flex;justify-content:center;align-item:center">🛒</p>
                    <p style="font-size:xx-small;color:grey;display:flex;justify-content:center;align-item:center">Cart</p>
                </a>
            </div>
        </nav>
        <div class="undernav">
            <img style="height:100%;width:100%" src="https://images.meesho.com/images/marketing/1760553615790.webp">
        </div>
        <div class="undernav2">
            <div class=undernav2_1>
                <div class="undernav_2_1_1">
                    <p style="font-size:xx-small">↩️ 7 Days Easy Returns</p>
                </div>
                <div class="undernav_2_1_1">
                    <p style="font-size:xx-small;padding-left:10px">💵 Cash on Delivery</p>
                </div>
                <div class="undernav_2_1_1">
                    <p style="font-size:xx-small">⬇️ Lowest Price</p>
                </div>
            </div>
        </div>
        <div class="undernav3">
            <a href="{{ route('productview','ethinicwear') }}">
                <div class="undernav3_1">
                    <img style="height:100%;width:100%" src="https://images.meesho.com/images/marketing/1744634654837.webp">
                </div>
                <p style="font-size:x-small;margin-left:40px;">Ethinic Wear</p>
            </a>
            <a href="{{ route('productview','menswear') }}">
                <div class="undernav3_1">
                    <img style="height:100%;width:100%" src="https://images.meesho.com/images/marketing/1744634780426.webp">
                </div>
                <p style="font-size:x-small;margin-left:40px;">Mens Wear</p>
            </a>
            <a href="{{ route('productview','subhamwear') }}">
                <div class="undernav3_1">
                    <img style="height:100%;width:100%" src="https://images.meesho.com/images/marketing/1744634871107.webp">
                </div>
                <p style="font-size:x-small;margin-left:40px;">Beauty Product</p>
            </a>
            <a href="">
                <div class="undernav3_1">
                    <img style="height:100%;width:100%" src="https://images.meesho.com/images/marketing/1744634835018.webp">
                </div>
                <p style="font-size:x-small;margin-left:40px;">Home Decor</p>
            </a>
            <a href="">
                <div class="undernav3_1">
                    <img style="height:100%;width:100%" src="https://images.meesho.com/images/marketing/1744634937295.webp">
                </div>
                <p style="font-size:x-small;margin-left:40px;">Grocery product</p>
            </a>
        </div>
    </body>
</html>
