import React, { useRef, useEffect, useState } from 'react';
import { motion } from 'framer-motion';

interface AnimateOnScrollProps {
    children: React.ReactNode;
    className?: string;
    delay?: number;
    direction?: 'up' | 'down' | 'left' | 'right';
    distance?: number;
}

const AnimateOnScroll: React.FC<AnimateOnScrollProps> = ({ 
    children, 
    className = '', 
    delay = 0,
    direction = 'up',
    distance = 50
}) => {
    const [isVisible, setIsVisible] = useState(false);
    const ref = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    setIsVisible(true);
                }
            },
            { threshold: 0.1 }
        );

        if (ref.current) {
            observer.observe(ref.current);
        }

        return () => {
            if (ref.current) {
                observer.unobserve(ref.current);
            }
        };
    }, []);

    const getInitialPosition = () => {
        switch (direction) {
            case 'up':
                return { y: distance, opacity: 0 };
            case 'down':
                return { y: -distance, opacity: 0 };
            case 'left':
                return { x: distance, opacity: 0 };
            case 'right':
                return { x: -distance, opacity: 0 };
            default:
                return { y: distance, opacity: 0 };
        }
    };

    const getAnimatePosition = () => {
        switch (direction) {
            case 'up':
                return { y: 0, opacity: 1 };
            case 'down':
                return { y: 0, opacity: 1 };
            case 'left':
                return { x: 0, opacity: 1 };
            case 'right':
                return { x: 0, opacity: 1 };
            default:
                return { y: 0, opacity: 1 };
        }
    };

    return (
        <motion.div
            ref={ref}
            className={className}
            initial={getInitialPosition()}
            animate={isVisible ? getAnimatePosition() : getInitialPosition()}
            transition={{
                duration: 0.6,
                delay: delay / 1000,
                ease: "easeOut"
            }}
        >
            {children}
        </motion.div>
    );
};

export default AnimateOnScroll;
