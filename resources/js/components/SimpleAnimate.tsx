import React from 'react';

interface SimpleAnimateProps {
    children: React.ReactNode;
    className?: string;
    delay?: number;
}

const SimpleAnimate: React.FC<SimpleAnimateProps> = ({ 
    children, 
    className = '', 
    delay = 0 
}) => {
    return (
        <div 
            className={`animate-fade-in-simple ${className}`}
            style={{ 
                animationDelay: `${delay}ms`,
                animationFillMode: 'both'
            }}
        >
            {children}
        </div>
    );
};

export default SimpleAnimate;
