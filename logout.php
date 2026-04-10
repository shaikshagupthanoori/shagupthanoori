/* Logout Page Specific Styles */
.logout-container {
    max-width: 500px;
    width: 100%;
    background: white;
    border-radius: 24px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.logout-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.logout-container h1 {
    font-family: 'Playfair Display', serif;
    color: #6B3FA0;
    margin-bottom: 15px;
    font-size: 1.8rem;
}

.logout-container p {
    color: #6B6885;
    margin-bottom: 30px;
    line-height: 1.6;
}

.button-group {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
}

.btn-logout {
    background: linear-gradient(135deg, #6B3FA0, #4A2A6E);
    color: white;
}

.btn-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(107, 63, 160, 0.3);
}

.btn-cancel {
    background: #F0EDF5;
    color: #6B3FA0;
}

.btn-cancel:hover {
    background: #D1CBE0;
    transform: translateY(-2px);
}

.user-info {
    background: #F8F6FC;
    padding: 15px;
    border-radius: 12px;
    margin: 20px 0;
}

.user-info p {
    margin-bottom: 5px;
    color: #4A2A6E;
}

.user-info strong {
    color: #6B3FA0;
}

@media (max-width: 480px) {
    .logout-container {
        padding: 30px 20px;
    }
    
    .button-group {
        flex-direction: column;
    }
    
    .btn-logout, .btn-cancel {
        text-align: center;
    }
    
    .logout-container h1 {
        font-size: 1.5rem;
    }
}