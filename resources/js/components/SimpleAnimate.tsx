import React from 'react';

interface SimpleAnimateProps {
    children: React.ReactNode;
    className?: string;
}

const SimpleAnimate: React.FC<SimpleAnimateProps> = ({ children, className = '' }) => {
    return (
        <div className={`animate-fade-in-simple ${className}`}>
            {children}
        </div>
    );
};

export default SimpleAnimate;
