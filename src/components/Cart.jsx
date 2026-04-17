import "./Cart.css";

const Cart = ({ cart, setCart }) => {

    const total = cart.reduce(
        (acc, item) => acc + item.price * (item.quantity || 1),
        0
    );

    const removeItem = (id) => {
        setCart(prev => prev.filter(item => item.id !== id))
    }

    const increaseQuantity = (id) => {
        setCart(prev =>
            prev.map(item =>
                item.id === id
                    ? { ...item, quantity: item.quantity + 1 }
                    : item
            ))

        filter(item => item.quantity > 0)
    }

    const decreaseQuantity = (id) => {
        setCart(prev =>
            prev
                .map(item =>
                    item.id === id
                        ? { ...item, quantity: item.quantity - 1 }
                        : item
                )
                .filter(item => item.quantity > 0)
        );
    };



    return (
        <div className="cart-container">
            <h2>Carrinho</h2>

            {cart.length === 0 ? (
                <p>Carrinho Vazio</p>
            ) : (
                cart.map((item, index) => (
                    <div key={index}>
                        {item.name} -
                        {item.price.toLocaleString('pt-BR', {
                            style: "currency",
                            currency: "BRL"
                        }
                        )}
                    </div>

                    
                ))

            )
            }

            <h3>
                Total: {total.toLocaleString("pt-BR", {
                    style: "currency",
                    currency: "BRL"
                })}
            </h3>
        </div>
    )
}

export default Cart;