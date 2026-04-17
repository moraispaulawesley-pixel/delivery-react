import React, { useState } from "react";
import { products } from "../assets/data/products";
import './categories.css'

const Categories = ({ setCart }) => {
  const [selectedCategory, setSelectedCategory] = useState("Todos");

  const categories = ["Todos", "Lanches", "Bebidas", "Porções"];

  const filteredProducts =
    selectedCategory === "Todos"
      ? products
      : products.filter((item) => item.category === selectedCategory);



  return (
    <div style={{ padding: "2rem" }}>
      <div className="container-buttons-cat">
        {categories.map((cat) => (
          <button
            key={cat}
            onClick={() => setSelectedCategory(cat)}
            className="button-cat"
          >
            {cat}
          </button>
        ))}
      </div>

      <div style={{ marginTop: "20px" }}>
        {filteredProducts.map((item) => (
          <div key={item.id}>
            <h3>{item.name}</h3>
            <p>{item.description}</p>
            <strong>
              {item.price.toLocaleString("pt-BR", {
                style: "currency",
                currency: "BRL"
              })}</strong>

            <button className="button-add" onClick={() =>
              setCart(prev => {
                const exists = prev.find(p => p.id === item.id);

                if (exists) {
                  return prev.map(p =>
                    p.id === item.id
                      ? { ...p, quantity: p.quantity + 1 }
                      : p
                  )
                }

                return [...prev, { ...item, quantity: 1 }];
              })
            }
            >

              Adicionar

            </button>

          </div>
        ))}
      </div>
    </div>


  );
};


export default Categories
