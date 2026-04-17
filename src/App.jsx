import { useState } from 'react'
import './App.css'
import Cart from './components/Cart'
import Categories from './components/Categories'

function App() {

  const [cart, setCart] = useState([])

  return (
    <div className="app">
      <h1>Delivery Apps</h1>

      <Categories setCart={setCart}/>
      <Cart cart={cart} setCart={setCart}/>
    </div>
  )
}

export default App
