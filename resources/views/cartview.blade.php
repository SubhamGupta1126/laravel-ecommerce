<html>
    <head>
        <title>Cart</title>
        <style>
            *{
                margin:0%;
                padding:0%;
            }
            html,css{
                height:100%;
                width:100%;
            }
            .whole{
                display:flex;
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
            .left{
                width:35%;
            }
            .right{
                width:65%;
            }
            .img{
                height:120px;
                width:120px;
                margin-left:60px;
                margin-top:80px;
            }
            table{
                width:80%;
                border-collapse: collapse;
                margin-top:35px;
                background-color:#ffffff;
            }

            th{
                background-color:#f2f2f2;
            }

            td, th{
                padding:12px;
                border-bottom:1px solid #ddd;
                text-align:center;
            }
            .grandtotal{
                height:25px;
                width:80px;
                margin-left:10px;
                margin-top:25px;
                margin-bottom:25px;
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
        </nav>
        <div class="whole">
            <div class="left">
                <div class="img">
                    <img style="height:100%;width:100%" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTZXCKKAZn0PdAw8uANEyi27XpyIsRF0A0lRw&s">
                </div>
                <p style="font-weight:bold;margin-top:15px;margin-left:40px">Your Shopping Cart<p>
            </div>
            <div class="right">
                <table>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                    @php $grandtotal=0; @endphp
                    @foreach($updcart as $i)
                    <tr>
                        <td>{{$i->name}}</td>
                        <td>{{$i->price}}</td>
                        <td>{{$i->quantity}}</td>
                        @php
                          $total=$i->price * $i->quantity;
                          $grandtotal=$grandtotal+$total;
                        @endphp
                        <td>₹{{ $total }}</td>
                        <td>
                            <a href="{{route('remove',$i->id)}}">
                                Remove
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </table>
                <div class="grandtotal">
                    <p style="font-weight:bold;font-size:15px">Total: ₹{{$grandtotal}}</p>
                </div>
            </div>
        </div>
    </body>
</html>
