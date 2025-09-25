import React from 'react';
import { motion } from 'framer-motion';

interface AnimateOnScrollProps {
    children: React.ReactNode;
    animation?: 'fadeInUp' | 'fadeInLeft' | 'fadeInRight' | 'scaleIn' | 'slideInUp';
    delay?: number;
    duration?: number;
    className?: string;
    useBlur?: boolean; // Nouveau paramètre pour contrôler l'effet blur
}

const AnimateOnScroll: React.FC<AnimateOnScrollProps> = ({
    children,
    animation = 'fadeInUp',
    delay = 0,
    duration = 0.6,
    className = '',
    useBlur = false, // Par défaut, pas de blur
}) => {
    const animationVariants = {
        fadeInUp: {
            hidden: { 
                opacity: 0, 
                y: 60,
                ...(useBlur && { filter: 'blur(10px)' })
            },
            visible: { 
                opacity: 1, 
                y: 0,
                ...(useBlur && { filter: 'blur(0px)' })
            }
        },
        fadeInLeft: {
            hidden: { 
                opacity: 0, 
                x: -60,
                ...(useBlur && { filter: 'blur(10px)' })
            },
            visible: { 
                opacity: 1, 
                x: 0,
                ...(useBlur && { filter: 'blur(0px)' })
            }
        },
        fadeInRight: {
            hidden: { 
                opacity: 0, 
                x: 60,
                ...(useBlur && { filter: 'blur(10px)' })
            },
            visible: { 
                opacity: 1, 
                x: 0,
                ...(useBlur && { filter: 'blur(0px)' })
            }
        },
        scaleIn: {
            hidden: { 
                opacity: 0, 
                scale: 0.8,
                ...(useBlur && { filter: 'blur(10px)' })
            },
            visible: { 
                opacity: 1, 
                scale: 1,
                ...(useBlur && { filter: 'blur(0px)' })
            }
        },
        slideInUp: {
            hidden: { 
                opacity: 0, 
                y: 40,
                ...(useBlur && { filter: 'blur(10px)' })
            },
            visible: { 
                opacity: 1, 
                y: 0,
                ...(useBlur && { filter: 'blur(0px)' })
            }
        }
    };

    return (
        <motion.div
            className={className}
            variants={animationVariants[animation]}
            initial="hidden"
            whileInView="visible"
            viewport={{ 
                once: true, 
                amount: 0.2,
                margin: "-50px"
            }}
            transition={{
                duration: duration,
                delay: delay,
                ease: [0.25, 0.46, 0.45, 0.94]
            }}
        >
            {children}
        </motion.div>
    );
};

export default AnimateOnScroll;